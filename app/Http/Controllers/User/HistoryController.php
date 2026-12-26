<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\UserJob;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class HistoryController extends Controller
{
    private const PER_PAGE = 25;

    public function index(Request $request): View
    {
        $user    = $request->user();
        $isAdmin = (bool) $user->is_admin;

        $filters = $request->validate([
            'q'      => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'string', 'max:50'],
            'from'   => ['nullable', 'date'],
            'to'     => array_merge(
                ['nullable', 'date'],
                $request->filled('from') ? ['after_or_equal:from'] : []
            ),
        ]);

        // El admin ve todo; un usuario normal solo lo suyo
        $base = UserJob::query()
            ->when(! $isAdmin, fn (Builder $query) => $query->where('user_id', $user->id));

        $byStatus = (clone $base)
            ->selectRaw('status, COUNT(*) as c')
            ->groupBy('status')
            ->pluck('c', 'status');

        $jobs = $this->applyFilters(clone $base, $filters, $isAdmin)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view('user.user_jobs', [
            'jobs'     => $jobs,
            'stats'    => $this->stats($base, $byStatus->all()),
            'statuses' => $byStatus->keys()->filter()->sort()->values(),
            'isAdmin'  => $isAdmin,
            'filters'  => $filters,
        ]);
    }

    /** Estadísticas generales, sin los filtros de búsqueda. */
    private function stats(Builder $base, array $byStatus): array
    {
        $totals = (clone $base)
            ->toBase()
            ->selectRaw(
                'COUNT(*) as total,
                 COUNT(DISTINCT user_id) as users,
                 SUM(CASE WHEN created_at >= ? THEN 1 ELSE 0 END) as last24',
                [now()->subDay()]
            )
            ->first();

        return [
            'total'     => (int) $totals->total,
            'completed' => (int) ($byStatus['completed'] ?? 0),
            'users'     => (int) $totals->users,
            'last24'    => (int) $totals->last24,
        ];
    }

    private function applyFilters(Builder $query, array $filters, bool $isAdmin): Builder
    {
        $term = trim($filters['q'] ?? '');

        // Comparar con '' permite buscar también "0"
        if ($term !== '') {
            $like    = '%' . addcslashes($term, '%_\\') . '%';
            $columns = ['model', 'jobs', 'ip_address'];

            if ($isAdmin) {
                $columns[] = 'username';
            }

            $query->where(function (Builder $where) use ($columns, $like) {
                foreach ($columns as $column) {
                    $where->orWhere($column, 'like', $like);
                }
            });
        }

        // Rangos sobre created_at sin DATE(), para poder usar el índice
        return $query
            ->when($filters['status'] ?? null, fn (Builder $q, $status) => $q->where('status', $status))
            ->when($filters['from'] ?? null, fn (Builder $q, $from) => $q->where('created_at', '>=', Carbon::parse($from)->startOfDay()))
            ->when($filters['to'] ?? null, fn (Builder $q, $to) => $q->where('created_at', '<=', Carbon::parse($to)->endOfDay()));
    }
}