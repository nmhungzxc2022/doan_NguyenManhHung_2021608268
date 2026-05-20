<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RevenueController extends Controller
{
    /**
     * Show revenue dashboard/statistics.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $isAdmin = $user && $user->role === 'admin';
        $isInstructor = $user && $user->role === 'instructor';

        if (! $isAdmin && ! $isInstructor) {
            abort(403, 'Bạn không có quyền xem thống kê doanh thu.');
        }
        // Use only real data and compute revenue = course.price * sold_count
        $successfulStatuses = ['completed', 'paid'];
        $currentYear = now()->year;

        // total orders (distinct) from orders table
        $totalOrders = Order::whereIn('status', $successfulStatuses)->count();

        // total distinct courses sold from order_items for successful orders
        $totalCoursesSold = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereIn('orders.status', $successfulStatuses)
            ->distinct('order_items.course_id')
            ->count('order_items.course_id');

        // total number of courses in system
        $currentCourses = Course::count();

        // Course revenue: course.price * COUNT(order_items.id)
        $courseRows = DB::table('courses')
            ->join('order_items', 'order_items.course_id', '=', 'courses.id')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereIn('orders.status', $successfulStatuses)
            ->selectRaw('courses.id, courses.title, courses.price, COUNT(order_items.id) as total_sold, (courses.price * COUNT(order_items.id)) as total_revenue')
            ->groupBy('courses.id', 'courses.title', 'courses.price')
            ->orderByDesc('total_revenue')
            ->get();

        $courseRevenue = $courseRows->map(function ($row) {
            return [
                'id' => $row->id,
                'title' => $row->title,
                'price' => (float) $row->price,
                'total_sold' => (int) $row->total_sold,
                'total_revenue' => (float) $row->total_revenue,
            ];
        })->values();

        // totalRevenue computed as sum of course price * sold_count (guaranteed correct math)
        $totalRevenue = $courseRevenue->sum('total_revenue');

        // Monthly details: for each month, compute sold_count per course and revenue = course.price * sold_count
        $monthlyRows = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('courses', 'courses.id', '=', 'order_items.course_id')
            ->whereIn('orders.status', $successfulStatuses)
            ->whereYear('orders.updated_at', $currentYear)
            ->selectRaw('MONTH(orders.updated_at) as month, courses.id as course_id, courses.title as course_title, courses.price as course_price, COUNT(order_items.id) as sold_count, (courses.price * COUNT(order_items.id)) as revenue')
            ->groupBy('month', 'courses.id', 'courses.title', 'courses.price')
            ->orderBy('month')
            ->orderByDesc('revenue')
            ->get();

        // Build monthlyDetails array
        $monthlyDetails = [];
        for ($m = 1; $m <= 12; $m++) {
            $rows = $monthlyRows->where('month', $m)->values();
            $items = $rows->map(function ($r) {
                return [
                    'course_id' => (int) $r->course_id,
                    'course_title' => $r->course_title,
                    'course_price' => (float) $r->course_price,
                    'sold_count' => (int) $r->sold_count,
                    'revenue' => (float) $r->revenue,
                ];
            })->all();

            $monthRevenue = array_reduce($items, fn($carry, $it) => $carry + $it['revenue'], 0.0);

            $monthlyDetails[$m] = [
                'month' => $m,
                'month_name' => $this->getMonthName($m),
                'revenue' => $monthRevenue,
                'items' => $items,
                'items_count' => count($items),
            ];
        }

        $totalRevenueFormatted = number_format($totalRevenue, 0, ',', '.');
        $maxMonthlyRevenue = max(array_map(fn($x) => $x['revenue'], $monthlyDetails)) ?: 1;

        return view('admin.revenue.index', compact(
            'totalRevenue',
            'totalRevenueFormatted',
            'totalOrders',
            'totalCoursesSold',
            'currentCourses',
            'monthlyDetails',
            'maxMonthlyRevenue',
            'courseRevenue',
            'isAdmin',
            'isInstructor'
        ));
    }

    /**
     * Get Vietnamese month name.
     */
    private function getMonthName($month): string
    {
        $months = [
            1 => 'Tháng 1',
            2 => 'Tháng 2',
            3 => 'Tháng 3',
            4 => 'Tháng 4',
            5 => 'Tháng 5',
            6 => 'Tháng 6',
            7 => 'Tháng 7',
            8 => 'Tháng 8',
            9 => 'Tháng 9',
            10 => 'Tháng 10',
            11 => 'Tháng 11',
            12 => 'Tháng 12',
        ];
        return $months[$month] ?? '';
    }
}
