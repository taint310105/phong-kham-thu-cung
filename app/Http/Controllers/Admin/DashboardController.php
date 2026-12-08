<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
class DashboardController extends Controller
{
    /**
     * Display admin dashboard.
     */
    public function index()
    {
        // Statistics
        $stats = [
            'total_users' => User::where('role', 'customer')->count(),
            'total_doctors' => User::where('role', 'doctor')->count(),
            'total_services' => Service::count(),
            'total_appointments' => Appointment::count(),
            'pending_appointments' => Appointment::where('status', 'pending')->count(),
            'completed_appointments' => Appointment::where('status', 'completed')->count(),
            'total_revenue' => Payment::where('status', 'success')->sum('amount'),
            'monthly_revenue' => Payment::where('status', 'success')
                ->whereMonth('paid_at', Carbon::now()->month)
                ->whereYear('paid_at', Carbon::now()->year)
                ->sum('amount'),
            'total_posts' => Post::count(),
            'published_posts' => Post::where('status', 'published')->count(),
        ];
        // Recent appointments
        $recentAppointments = Appointment::with(['customer', 'pet', 'doctor', 'service'])
            ->latest()
            ->take(5)
            ->get();
        // Recent payments
        $recentPayments = Payment::with('appointment.customer', 'appointment.pet')
            ->where('status', 'success')
            ->latest('paid_at')
            ->take(5)
            ->get();
        // Upcoming appointments
        $upcomingAppointments = Appointment::with(['customer', 'pet', 'doctor', 'service'])
            ->where('status', 'confirmed')
            ->where('appointment_date', '>=', Carbon::today())
            ->orderBy('appointment_date')
            ->orderBy('time_slot')
            ->take(5)
            ->get();
        // Revenue chart data (last 6 months)
        $revenueData = [];
        $revenueLabels = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $revenueLabels[] = $date->format('M Y');
            $revenueData[] = Payment::where('status', 'success')
                ->whereMonth('paid_at', $date->month)
                ->whereYear('paid_at', $date->year)
                ->sum('amount');
        }
        // Appointment status distribution
        $appointmentStatuses = Appointment::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();
        return view('admin.dashboard', compact(
            'stats',
            'recentAppointments',
            'recentPayments',
            'upcomingAppointments',
            'revenueData',
            'revenueLabels',
            'appointmentStatuses'
        ));
    }
}
