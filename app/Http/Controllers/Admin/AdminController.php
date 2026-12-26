<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Notifications\Auth\InviteUser;
use App\Rules\UniqueEmail;
use App\Support\Access;
use App\Support\Audit;
use App\Support\RoleAssignment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Password as PasswordBroker;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use App\Helpers\Installation\Doctor;
use App\Http\Controllers\Auth\SocialLoginController;

use App\Models\SocialAccount;
use App\Models\User;
use App\Models\Protection\ProtectionValidation;
use App\Support\Attention;
use App\Support\LogStats;
use Illuminate\Http\JsonResponse;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Spatie\Activitylog\Models\Activity;

use App\Models\Auth\Role\Role;
class AdminController extends Controller
{
   /**
     * The users, or with ?deleted=1 the deleted ones, which can be restored.
     */
    public function show(Request $request): View
    {
        $showingDeleted = $request->boolean('deleted');
        $q = trim((string) $request->string('q'));

        $query = $showingDeleted ? User::onlyTrashed() : User::query();

        $users = $query
            ->with('roles')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($query) use ($q) {
                    $query->where('name', 'like', "%{$q}%")
                          ->orWhere('email', 'like', "%{$q}%");
                });
            })
            ->orderBy('email', 'asc')
            ->paginate();

        return view('admin.users.index', [
            'users'          => $users,
            'showingDeleted' => $showingDeleted,
            'deletedCount'   => User::onlyTrashed()->count(),
        ]);
    }

    /**
     * What an admin should know at a glance: who joined, who needs help,
     * how many plans are active and how well accounts are protected, then the
     * newest users, the latest changes and the logs, each for the viewers whose
     * permissions open the screen it leads to.
     */
    public function index(Request $request, Attention $attention): View
    {
        /** @var User $viewer */
        $viewer = $request->user();

        $counts = [
            'users' => User::count(),
            'users_new' => User::where('created_at', '>=', now()->subDays(7))->count(),
            'users_unconfirmed' => User::where('confirmed', false)->count(),
            'users_inactive' => User::where('active', false)->count(),
            'two_factor' => User::whereNotNull('two_factor_confirmed_at')->count(),
            'memberships' => config('protection.enabled') ? $this->activeMemberships() : null,

            // --- Herramientas ---
            'tools'       => DB::table('tools_list')->count(),
            'tools_files' => DB::table('tools_list')->where('type', 'file')->count(),
            'tools_links' => DB::table('tools_list')->where('type', 'link')->count(),
        ];

        return view('admin.dashboard', [
            'counts' => $counts,
            'attention' => $attention->for($viewer),
            'quickActions' => $attention->quickActions($viewer),
            'signups' => $this->signups(),
            'doctorFailures' => collect((new Doctor)->checks())->reject(fn (array $row) => $row['ok'])->values(),
            'recentUsers' => $viewer->can('users.manage') ? User::latest()->limit(6)->get() : null,
            'recentActivity' => $viewer->can('activity.view') ? Activity::with('causer')->latest()->limit(6)->get() : null,

            // --- Herramientas recientes ---
            'recentTools' => $viewer->can('tools.manage')
                ? DB::table('tools_list')->orderByDesc('id')->limit(6)->get()
                : null,
        ]);
    }

    /**
     * New accounts on each of the last 14 days, oldest first. Grouped in PHP so
     * that it works the same on SQLite, MariaDB and PostgreSQL.
     *
     * @return list<array{date: Carbon, count: int}>
     */
    private function signups(): array
    {
        $first = now()->subDays(13)->startOfDay();
        $byDay = User::where('created_at', '>=', $first)->pluck('created_at')
            ->countBy(fn ($created) => Carbon::parse($created)->toDateString());

        return collect(range(0, 13))->map(fn (int $offset) => [
            'date' => $first->copy()->addDays($offset),
            'count' => (int) ($byDay[$first->copy()->addDays($offset)->toDateString()] ?? 0),
        ])->all();
    }

    public function getLogChartData(Request $request, LogStats $logs): JsonResponse
    {
        $data = $request->validate([
            'start' => 'required|date|before_or_equal:now',
            'end' => 'required|date|after_or_equal:start',
        ]);

        // At most one year of days, so a typo cannot make the request run forever.
        abort_if(Carbon::parse($data['start'])->diffInDays($data['end']) > 366, 422);

        return response()->json($logs->between(Carbon::parse($data['start']), Carbon::parse($data['end'])));
    }

    /**
     * The users whose stored validation says that their plan is valid. Kept for
     * a minute: the dashboard is the admin' landing page.
     */
    private function activeMemberships(): int
    {
        $module = (string) config('protection.membership.product_module_number');

        return Cache::remember('dashboard.active_memberships.'.$module, 60, fn () => ProtectionValidation::validUserIds($module)->count());
    }

    /**
     * How people sign in: the accounts with no linked provider, then the accounts
     * linked to each provider. An account linked to two providers counts for both.
     */
    public function getRegistrationChartData(): JsonResponse
    {
        $linked = SocialAccount::query()
            ->selectRaw('provider, count(distinct user_id) as accounts')
            ->groupBy('provider')
            ->pluck('accounts', 'provider');

        $data = ['registration_form' => User::whereDoesntHave('providers')->count()];

        foreach (SocialLoginController::PROVIDERS as $provider) {
            $data[$provider] = (int) ($linked[$provider] ?? 0);
        }

        return response()->json($data);
    }
}
