<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Coupon;
use App\Models\Participant;
use App\Models\Registration;
use Illuminate\View\View;

class DashboardController extends Controller
{

    public function index(): View
    {
        // ── Total Events ──────────────────────────────────────────────────────
        $totalEvents = Event::count();

        // ── Peserta: total unik & perbandingan bulan ini vs bulan lalu ───────
        $totalParticipants = Participant::count();

        $participantsThisMonth = Participant::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();

        $participantsLastMonth = Participant::whereYear('created_at', now()->subMonth()->year)
            ->whereMonth('created_at', now()->subMonth()->month)
            ->count();

        $participantGrowth = null;
        $participantGrowthPositive = true;
        if ($participantsLastMonth > 0) {
            $participantGrowthRaw = (($participantsThisMonth - $participantsLastMonth) / $participantsLastMonth) * 100;
            $participantGrowthPositive = $participantGrowthRaw >= 0;
            $participantGrowth = abs(round($participantGrowthRaw, 1));
        }

        // ── Pendapatan: total paid & perbandingan bulan ini vs bulan lalu ────
        $totalRevenue = Registration::where('payment_status', 'paid')->sum('final_price');

        $revenueThisMonth = Registration::where('payment_status', 'paid')
            ->whereYear('paid_at', now()->year)
            ->whereMonth('paid_at', now()->month)
            ->sum('final_price');

        $revenueLastMonth = Registration::where('payment_status', 'paid')
            ->whereYear('paid_at', now()->subMonth()->year)
            ->whereMonth('paid_at', now()->subMonth()->month)
            ->sum('final_price');

        $revenueGrowth = null;
        $revenueGrowthPositive = true;
        if ($revenueLastMonth > 0) {
            $revenueGrowthRaw = (($revenueThisMonth - $revenueLastMonth) / $revenueLastMonth) * 100;
            $revenueGrowthPositive = $revenueGrowthRaw >= 0;
            $revenueGrowth = abs(round($revenueGrowthRaw, 1));
        }

        // ── Kupon Aktif ───────────────────────────────────────────────────────
        $activeCoupons = Coupon::where('is_active', true)->get()->filter(fn($c) => $c->isValid())->count();

        // ── Chart: jumlah pendaftaran (paid) per bulan tahun ini ─────────────
        $driverName = Registration::resolveConnection()->getDriverName();
        if ($driverName === 'sqlite') {
            $activityQuery = Registration::where('payment_status', 'paid')
                ->selectRaw('strftime("%m", paid_at) as month, COUNT(*) as total')
                ->whereYear('paid_at', now()->year)
                ->groupBy('month')
                ->get();
            $eventActivity = $activityQuery->pluck('total', 'month')
                ->mapWithKeys(fn ($val, $key) => [(int)$key => $val]);
        } else {
            $eventActivity = Registration::where('payment_status', 'paid')
                ->selectRaw('MONTH(paid_at) as month, COUNT(*) as total')
                ->whereYear('paid_at', now()->year)
                ->groupBy('month')
                ->pluck('total', 'month');
        }

        $chartLabels = collect(range(1, 12))->map(fn ($m) => date('M', mktime(0, 0, 0, $m, 1)));
        $chartData   = collect(range(1, 12))->map(fn ($m) => $eventActivity[$m] ?? 0);

        // ── Event Mendatang ───────────────────────────────────────────────────
        $upcomingEvents = Event::with(['city', 'category'])
            ->where('event_date', '>=', now())
            ->orderBy('event_date')
            ->take(5)
            ->get();

        // ── Pending (belum bayar) ──────────────────────────────────────────────
        $pendingCount = Registration::where('payment_status', 'pending')->count();

        return view('admin.dashboard', compact(
            'totalEvents',
            'totalParticipants',
            'participantGrowth',
            'participantGrowthPositive',
            'totalRevenue',
            'revenueGrowth',
            'revenueGrowthPositive',
            'activeCoupons',
            'chartLabels',
            'chartData',
            'upcomingEvents',
            'pendingCount',
        ));
    }
}