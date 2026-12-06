<?php

namespace App\Http\Controllers;

use App\Models\CustomerOrder;
use App\Models\Item;
use App\Models\Order;
use Carbon\Carbon;
use App\Models\Contact;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = Item::latest()->take(10)->get();
        $recentOrders = Order::orderBy('created_at', 'desc')->limit(10)->get();
        $dailyOrders = Order::whereDate('created_at', Carbon::today())->count();

        // Get the total daily income for today
        $dailyIncome = Order::whereDate('created_at', Carbon::today())->sum('total_price');

        // Get the total daily income for the current week
        $currentWeekIncome = Order::whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->sum('total_price');

        // Get the total daily income for the previous week
        $previousWeekIncome = Order::whereBetween('created_at', [Carbon::now()->startOfWeek()->subWeek(), Carbon::now()->endOfWeek()->subWeek()])->sum('total_price');

        // Calculate the percentage change in income
        $percentageChangeIncome = 0;
        if ($previousWeekIncome != 0) {
            $percentageChangeIncome = (($currentWeekIncome - $previousWeekIncome) / abs($previousWeekIncome)) * 100;
        }

        // Get the total number of daily orders for the current week
        $currentWeekOrders = Order::whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->count();

        // Get the total number of daily orders for the previous week
        $previousWeekOrders = Order::whereBetween('created_at', [Carbon::now()->startOfWeek()->subWeek(), Carbon::now()->endOfWeek()->subWeek()])->count();

        // Calculate the percentage change in daily orders
        $percentageChange = 0;
        if ($previousWeekOrders != 0) {
            $percentageChange = (($currentWeekOrders - $previousWeekOrders) / abs($previousWeekOrders)) * 100;
        }

        // Calculate the conversion rate
        $conversionRate = 0;
        if ($currentWeekIncome != 0) {
            $conversionRate = ($currentWeekOrders / $currentWeekIncome) * 100;
        }

        // Calculate the average order value
        $averageOrderValue = ($currentWeekOrders > 0) ? $currentWeekIncome / $currentWeekOrders : 0;

        // Get the total income
        $totalIncome = Order::sum('total_price');

        // Get the total number of orders
        $totalOrders = Order::count();

        return view('admin/dashboard', compact(
            'items',
            'recentOrders',
            'dailyOrders',
            'percentageChange',
            'dailyIncome',
            'percentageChangeIncome',
            'conversionRate',
            'averageOrderValue',
            'totalIncome',
            'totalOrders'
        ));
    }

    public function product()
    {
        return view('admin/product');
    }

    public function orders()
    {
        $order_pending = Order::where('status', 'pending')->get();
        $order_process = Order::where('status', 'processed')->get();
        $order_shipped = Order::where('status', 'shipped')->get();
        $order_delivered = Order::where('status', 'delivered')->get();
        $order_completed = Order::where('status', 'completed')->get();
        return view('admin/orders', compact(
            'order_pending',
            'order_process',
            'order_shipped',
            'order_delivered',
            'order_completed'
        ));
    }

    public function customer()
    {
        $customerOrder = CustomerOrder::all();
        return view('admin/customer', compact('customerOrder'));
    }

    public function users()
    {
        $userMessages = Contact::all();
        return view('admin/users', compact('userMessages'));
    }

    public function sales()
    {
        $todaySales = Order::whereDate('created_at', Carbon::today())
            ->where('status', '!=', 'pending')
            ->get();

        $weeklySales = Order::whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
            ->where('status', '!=', 'pending')
            ->get();

        $monthlySales = Order::whereYear('created_at', Carbon::now()->year)
            ->whereMonth('created_at', '<=', Carbon::now()->month)
            ->where('status', '!=', 'pending')
            ->get();

        $yearlySales = Order::whereYear('created_at', Carbon::now()->year)
            ->where('status', '!=', 'pending')
            ->get();

        $dailyData = [];
        foreach ($todaySales as $sale) {
            $timeLabel = $sale->created_at->format('h:i A');
            $dailyData[$timeLabel] = $sale->total_price;
        }

        $weeklyData = [];
        $daysOfWeek = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        foreach ($daysOfWeek as $day) {
            $weeklyData[$day] = 0; // Initialize data for each day to 0
        }

        foreach ($weeklySales as $sale) {
            $dayOfWeek = $sale->created_at->format('l');
            $weeklyData[$dayOfWeek] += $sale->total_price; // Accumulate the total price for each day
        }

        $months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

        $monthlyData = [];

        foreach ($months as $month) {
            $monthlyData[$month] = 0; // Initialize data for each month to 0
        }

        foreach ($monthlySales as $sale) {
            $month = $sale->created_at->format('F');
            $monthlyData[$month] += $sale->total_price; // Accumulate the total price for each month
        }

        $years = [];

        $yearlyData = [];

        foreach ($yearlySales as $sale) {
            $year = $sale->created_at->format('Y');
            $years[] = $year; // Add the year to the array if it's not already present
            if (!isset($yearlyData[$year])) {
                $yearlyData[$year] = 0; // Initialize data for the year to 0
            }
            $yearlyData[$year] += $sale->total_price; // Accumulate the total price for the year
        }

        $years = array_unique($years); // Remove duplicate years
        sort($years); // Sort the years in ascending order

        // Calculate the count of unique years
        $currentYear = Carbon::now()->year;
        $yearlyDataCount = count($years);

        return view('/admin/sales', compact(
            'todaySales',
            'weeklySales',
            'monthlySales',
            'yearlySales',
            'dailyData',
            'daysOfWeek',
            'weeklyData',
            'months',
            'monthlyData',
            'years',
            'yearlyData',
            'currentYear',
            'yearlyDataCount'
        ));
    }

    public function deleteMessage($id)
    {
        $message = Contact::findOrFail($id);
        $message->delete();
        return redirect()->back()->with('success', 'Message deleted successfully.');
    }
}
