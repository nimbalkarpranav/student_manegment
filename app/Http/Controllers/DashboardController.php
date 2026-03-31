<?php

namespace App\Http\Controllers;

use App\Models\corse;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Course;
use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // USER COUNTS
        $totalStudents = User::where('role', 'student')->count();
        $totalTeachers = User::where('role', 'teacher')->count();

        // COURSES
        $totalCourses = corse::count();

        // ORDERS
        $totalOrders = Order::count();
        $completedOrders = Order::where('order_status', 'completed')->count();
        $pendingOrders = Order::whereIn('order_status', ['pending', 'processing'])->count();

        // TODAY REGISTRATIONS
        $todayStudents = User::where('role', 'student')
            ->whereDate('created_at', Carbon::today())
            ->count();

        // TODAY SALES
        $todaySales = Order::where('order_status', 'completed')
            ->whereDate('created_at', Carbon::today())
            ->sum('total_amount');

        // TOTAL REVENUE
        $totalRevenue = Order::where('order_status', 'completed')->sum('total_amount');

        // TODAY ORDERS COUNT
        $todayOrders = Order::whereDate('created_at', Carbon::today())->count();

        // RECENT ORDERS (last 5)
        $recentOrders = Order::with('user')->latest()->take(5)->get();

        // TOP COURSES (by purchases)
        $topCourses =  corse::withCount([
            'orderItems as purchases_count' => function ($query) {
                $query->select(DB::raw('SUM(quantity)'));
            }
        ])
        ->orderBy('purchases_count', 'desc')
        ->take(5)
        ->get();

        // WEEKLY REVENUE DATA (last 7 days)
        $weeklyRevenue = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $revenue = Order::where('order_status', 'completed')
                ->whereDate('created_at', $date)
                ->sum('total_amount');
            $weeklyRevenue[] = $revenue;
        }

        // MONTHLY GROWTH
        $lastMonthStudents = User::where('role', 'student')
            ->whereBetween('created_at', [
                Carbon::now()->subMonth()->startOfMonth(),
                Carbon::now()->subMonth()->endOfMonth()
            ])
            ->count();

        $studentGrowth = $lastMonthStudents > 0
            ? round((($totalStudents - $lastMonthStudents) / $lastMonthStudents) * 100, 1)
            : 0;

        // AVERAGE ORDER VALUE
        $avgOrderValue = $completedOrders > 0
            ? round($totalRevenue / $completedOrders, 2)
            : 0;

        // Order completion rate for footer
        $completionRate = $totalOrders > 0
            ? round(($completedOrders / $totalOrders) * 100, 1)
            : 0;

        return view('admin.dashboard', compact(
            'totalStudents',
            'totalTeachers',
            'totalCourses',
            'totalOrders',
            'completedOrders',
            'pendingOrders',
            'todayStudents',
            'todaySales',
            'totalRevenue',
            'todayOrders',
            'recentOrders',
            'topCourses',
            'weeklyRevenue',
            'studentGrowth',
            'avgOrderValue',
            'completionRate'
        ));
    }
}
