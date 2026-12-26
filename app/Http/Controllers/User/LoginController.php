<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\HwidLog;
use Illuminate\Http\Request;

class LoginController extends Controller
{
     public function fetch_login_data(Request $request)
    {
        $user    = $request->user();
        $isAdmin = (bool) $user->is_admin;

        $request->validate([
            'q'    => ['nullable', 'string', 'max:100'],
            'from' => ['nullable', 'date'],
            'to'   => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        // Base: admin ve todo, usuario normal solo lo suyo
        $base = HwidLog::query();
        if (! $isAdmin) {
            $base->where('hwid_logs.user_id', $user->id);
        }

        // Estadísticas (sin filtros de búsqueda)
        $stats = [
            'total'  => (clone $base)->count(),
            'users'  => (clone $base)->distinct('user_id')->count('user_id'),
            'last24' => (clone $base)->where('created_at', '>=', now()->subDay())->count(),
        ];

        // Listado filtrado
        $query = (clone $base)->with('user:id,username,name,email');

        if ($q = trim((string) $request->input('q'))) {
            $like = '%' . addcslashes($q, '%_\\') . '%';
            $query->where(function ($w) use ($like, $isAdmin) {
                $w->where('old_hwid', 'like', $like)
                  ->orWhere('new_hwid', 'like', $like)
                  ->orWhere('ip_address', 'like', $like);

                if ($isAdmin) {
                    $w->orWhereHas('user', function ($u) use ($like) {
                        $u->where('username', 'like', $like)
                          ->orWhere('name', 'like', $like)
                          ->orWhere('email', 'like', $like);
                    });
                }
            });
        }

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->input('from'));
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->input('to'));
        }

        $logs = $query->orderByDesc('created_at')
                      ->orderByDesc('id')
                      ->paginate(25)
                      ->withQueryString();

        return view('user.login_history', [
            'logs'    => $logs,
            'stats'   => $stats,
            'isAdmin' => $isAdmin,
            'filters' => $request->only(['q', 'from', 'to']),
        ]);
    }
}
