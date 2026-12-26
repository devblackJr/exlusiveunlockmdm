<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
class UserDashboarController extends Controller
{
        public function dashboard_home()
    {   $user = auth()->user();

        $purchase = $user->purchase_at ? \Carbon\Carbon::parse($user->purchase_at) : null;
        $expires  = $user->expired_at  ? \Carbon\Carbon::parse($user->expired_at)  : null;
        $now      = now();

        // Tiempo restante
        if ($expires) {
            $timeRemaining = $expires->isPast()
                ? 'Expired'
                : $expires->diffForHumans($now, ['parts' => 2, 'short' => true]);
        } else {
            $timeRemaining = '—';
        }

        // Tiempo usado (desde purchase hasta ahora o hasta expires)
        if ($purchase) {
            $end = ($expires && $expires->isPast()) ? $expires : $now;
            $timeUsed = $purchase->diffForHumans($end, ['parts' => 2, 'short' => true]);
        } else {
            $timeUsed = '—';
        }

        // Progreso (%)
        $progress = 0;
        if ($purchase && $expires && $expires->gt($purchase)) {
            $total = $purchase->diffInSeconds($expires);
            $used  = $purchase->diffInSeconds($now, false);
            $progress = (int) max(0, min(100, round(($used / $total) * 100)));
        } elseif ($expires && $expires->isPast()) {
            $progress = 100;
        }

        return view('user.dashboard', [
            'displayName'   => $user->name ?? $user->username ?? $user->email,
            'license'       => $user->license,
            'balance'       => number_format((float) $user->balance, 2),
            'currency'      => $user->currency,
            'overDue'       => (float) $user->over_due,
            'purchase'      => $purchase,
            'expires'       => $expires,
            'timeRemaining' => $timeRemaining,
            'timeUsed'      => $timeUsed,
            'progress'      => $progress,
        ]);
       
    }
    public function frontend_home()
    {
        return view('frontend.homepage'); // adjust to your actual view
    }
     public function file_stream()
    {
        return view('frontend.file_stream'); // adjust to your actual view
    }
    
    public function admin_login()
    {
        return view('auth.login'); // adjust to your actual view
    }
        
public function fetch_reseller_data()
    {
        $resellers = DB::table('distributor_reseller')
            ->orderBy('name')
            ->get()
            ->map(function ($row) {
                $fallback = asset('assets/img/default-avatar.png');

                return [
                    'name'     => $row->name,
                    'position' => $row->position ?: 'Reseller',
                    'image'    => $row->pict_link ?: $fallback,
                    'fallback_avatar' => $fallback,
                    'social'   => [
                        'facebook' => $row->facebook_link,
                        'whatsapp' => $row->whatsapp_link,
                        'telegram' => $row->telegram_link,
                        'website'  => $row->website_link,
                    ],
                ];
            })
            ->toArray();

        return view('frontend.reseller_list', [
            'resellers'      => $resellers,
            'totalResellers' => count($resellers),
            'siteTitle'      => config('app.name', 'Our Site'),
            'siteMetaTitle'  => 'Resellers',
            'siteMetaDes'    => 'Meet our verified global reseller partners.',
            'siteKeyword'    => 'resellers, partners, distributors',
            'siteLogo'       => null,
        ]);
    }
}
