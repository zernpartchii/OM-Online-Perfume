<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\CustomerOrder;
use App\Models\Item;
use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * Admin back office. Every figure shown here is computed from the database;
 * nothing is estimated or hard-coded.
 */
class AdminController extends Controller
{
    public const PER_PAGE = [10, 25, 50, 100];

    public const STATUSES = [
        'pending' => 'Pending',
        'processed' => 'Processed',
        'shipped' => 'Shipped',
        'delivered' => 'Delivered',
        'completed' => 'Completed',
    ];

    /* ----------------------------------------------------------------- */
    /* Dashboard                                                         */
    /* ----------------------------------------------------------------- */

    public function index()
    {
        $weekStart = Carbon::now()->startOfWeek();
        $weekEnd = Carbon::now()->endOfWeek();
        $lastWeekStart = $weekStart->copy()->subWeek();
        $lastWeekEnd = $weekEnd->copy()->subWeek();

        $dailyOrders = Order::whereDate('created_at', Carbon::today())->count();
        $dailyIncome = (float) Order::whereDate('created_at', Carbon::today())->sum('total_price');

        $currentWeekIncome = (float) Order::whereBetween('created_at', [$weekStart, $weekEnd])->sum('total_price');
        $previousWeekIncome = (float) Order::whereBetween('created_at', [$lastWeekStart, $lastWeekEnd])->sum('total_price');
        $currentWeekOrders = Order::whereBetween('created_at', [$weekStart, $weekEnd])->count();
        $previousWeekOrders = Order::whereBetween('created_at', [$lastWeekStart, $lastWeekEnd])->count();

        $metrics = [
            'dailyIncome' => $dailyIncome,
            'dailyOrders' => $dailyOrders,
            'weekIncome' => $currentWeekIncome,
            'weekIncomeChange' => $this->percentChange($currentWeekIncome, $previousWeekIncome),
            'weekOrders' => $currentWeekOrders,
            'weekOrdersChange' => $this->percentChange($currentWeekOrders, $previousWeekOrders),
            'averageOrderValue' => $currentWeekOrders > 0 ? $currentWeekIncome / $currentWeekOrders : null,
            'totalIncome' => (float) Order::sum('total_price'),
            'totalOrders' => Order::count(),
            'customers' => User::where('role', '!=', 'admin')->count(),
            'products' => Item::count(),
            'lowStock' => Item::where('qty', '>', 0)->where('qty', '<=', Item::LOW_STOCK)->count(),
            'outOfStock' => Item::where('qty', '<=', 0)->count(),
        ];

        $statusCounts = $this->statusCounts(Order::query());
        $metrics['pendingOrders'] = $statusCounts['pending'];
        $metrics['completedOrders'] = $statusCounts['completed'];

        // Last 30 days of orders, grouped per day in PHP so it works on any database.
        $from = Carbon::today()->subDays(29);
        $recent = Order::where('created_at', '>=', $from)->get(['created_at', 'total_price']);
        $chart = ['labels' => [], 'revenue' => [], 'orders' => []];
        for ($day = $from->copy(); $day->lte(Carbon::today()); $day->addDay()) {
            $sameDay = $recent->filter(fn ($o) => $o->created_at->isSameDay($day));
            $chart['labels'][] = $day->format('M j');
            $chart['revenue'][] = round((float) $sameDay->sum('total_price'), 2);
            $chart['orders'][] = $sameDay->count();
        }
        $chart['hasData'] = $recent->isNotEmpty();

        $recentOrders = Order::latest()->limit(8)->get();
        $inventoryAlerts = Item::where('qty', '<=', Item::LOW_STOCK)->orderBy('qty')->orderBy('item')->limit(6)->get();
        $latestFeedback = Contact::latest()->limit(4)->get();

        return view('admin.dashboard', compact('metrics', 'statusCounts', 'chart', 'recentOrders', 'inventoryAlerts', 'latestFeedback'));
    }

    /* ----------------------------------------------------------------- */
    /* Orders                                                            */
    /* ----------------------------------------------------------------- */

    public function orders(Request $request)
    {
        $filters = $this->filters($request, [
            'status' => 'nullable|in:' . implode(',', array_keys(self::STATUSES)),
            'q' => 'nullable|string|max:100',
            'from' => 'nullable|date',
            'to' => 'nullable|date',
            'sort' => 'nullable|in:newest,oldest,total_desc,total_asc,customer',
        ]);

        $base = Order::query()
            ->when($filters['q'] ?? null, fn ($q, $term) => $this->searchOrders($q, $term))
            ->when($filters['from'] ?? null, fn ($q, $from) => $q->whereDate('created_at', '>=', $from))
            ->when($filters['to'] ?? null, fn ($q, $to) => $q->whereDate('created_at', '<=', $to));

        $statusCounts = $this->statusCounts(clone $base);

        $orders = (clone $base)
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->whereIn('status', $this->statusValues($status)))
            ->tap(fn ($q) => $this->sortOrders($q, $filters['sort'] ?? 'newest'))
            ->paginate($filters['per_page'])
            ->withQueryString();

        return view('admin.orders', [
            'orders' => $orders,
            'filters' => $filters,
            'statusCounts' => $statusCounts,
            'statuses' => self::STATUSES,
        ]);
    }

    public function showOrder($id)
    {
        $order = Order::with(['customerOrders.item', 'user'])->findOrFail($id);

        return view('admin.order-show', ['order' => $order, 'statuses' => self::STATUSES]);
    }

    /** Order lines (one row per product in an order). */
    public function customer(Request $request)
    {
        $filters = $this->filters($request, [
            'q' => 'nullable|string|max:100',
            'status' => 'nullable|in:' . implode(',', array_keys(self::STATUSES)),
            'sort' => 'nullable|in:newest,oldest,qty_desc,total_desc,total_asc',
        ]);

        $lines = CustomerOrder::query()
            ->with(['order', 'item'])
            ->whereHas('order')
            ->when($filters['q'] ?? null, function ($query, $term) {
                $query->where(function ($q) use ($term) {
                    $q->whereHas('order', fn ($o) => $this->searchOrders($o, $term))
                        ->orWhereHas('item', fn ($i) => $i->where('item', 'like', "%{$term}%")->orWhere('brand', 'like', "%{$term}%"));
                });
            })
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->whereHas('order', fn ($o) => $o->whereIn('status', $this->statusValues($status))))
            ->tap(function ($q) use ($filters) {
                match ($filters['sort'] ?? 'newest') {
                    'oldest' => $q->oldest('id'),
                    'qty_desc' => $q->orderByDesc('quantity')->latest('id'),
                    'total_desc' => $q->orderByDesc('total_price')->latest('id'),
                    'total_asc' => $q->orderBy('total_price')->latest('id'),
                    default => $q->latest('id'),
                };
            })
            ->paginate($filters['per_page'])
            ->withQueryString();

        return view('admin.customer', ['lines' => $lines, 'filters' => $filters, 'statuses' => self::STATUSES]);
    }

    /* ----------------------------------------------------------------- */
    /* Customer feedback                                                 */
    /* ----------------------------------------------------------------- */

    public function users(Request $request)
    {
        $filters = $this->filters($request, [
            'q' => 'nullable|string|max:100',
            'sort' => 'nullable|in:newest,oldest,name',
        ]);

        $messages = Contact::query()
            ->when($filters['q'] ?? null, function ($query, $term) {
                $query->where(fn ($q) => $q->where('name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%")
                    ->orWhere('phone', 'like', "%{$term}%")
                    ->orWhere('comment', 'like', "%{$term}%"));
            })
            ->tap(function ($q) use ($filters) {
                match ($filters['sort'] ?? 'newest') {
                    'oldest' => $q->oldest('id'),
                    'name' => $q->orderBy('name'),
                    default => $q->latest('id'),
                };
            })
            ->paginate($filters['per_page'])
            ->withQueryString();

        return view('admin.users', ['messages' => $messages, 'filters' => $filters, 'total' => Contact::count()]);
    }

    public function deleteMessage($id)
    {
        $message = Contact::findOrFail($id);
        $message->delete();

        return redirect()->back()->with('success', 'Message deleted successfully.');
    }

    /* ----------------------------------------------------------------- */
    /* Sales                                                             */
    /* ----------------------------------------------------------------- */

    /** Sales figures count every order that has moved past "pending". */
    public function sales()
    {
        $now = Carbon::now();
        $sales = fn () => Order::where('status', '!=', 'pending');

        $period = function (Carbon $from, Carbon $to) use ($sales) {
            $query = $sales()->whereBetween('created_at', [$from, $to]);

            return ['total' => (float) (clone $query)->sum('total_price'), 'count' => $query->count()];
        };

        $kpis = [
            'today' => ['label' => 'Today', 'hint' => $now->format('M j, Y')] + $period($now->copy()->startOfDay(), $now->copy()->endOfDay()),
            'week' => ['label' => 'This week', 'hint' => $now->copy()->startOfWeek()->format('M j') . ' – ' . $now->copy()->endOfWeek()->format('M j')] + $period($now->copy()->startOfWeek(), $now->copy()->endOfWeek()),
            'month' => ['label' => 'This month', 'hint' => $now->format('F Y')] + $period($now->copy()->startOfMonth(), $now->copy()->endOfMonth()),
            'year' => ['label' => 'This year', 'hint' => $now->format('Y')] + $period($now->copy()->startOfYear(), $now->copy()->endOfYear()),
        ];

        // Today, by hour.
        $today = $sales()->whereDate('created_at', $now->toDateString())->get(['created_at', 'total_price']);
        $hourly = array_fill(0, 24, 0.0);
        foreach ($today as $order) {
            $hourly[(int) $order->created_at->format('G')] += (float) $order->total_price;
        }

        // This week, by day.
        $daysOfWeek = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $weekly = array_fill_keys($daysOfWeek, 0.0);
        foreach ($sales()->whereBetween('created_at', [$now->copy()->startOfWeek(), $now->copy()->endOfWeek()])->get(['created_at', 'total_price']) as $order) {
            $weekly[$order->created_at->format('l')] += (float) $order->total_price;
        }

        // This year, by month.
        $months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        $monthly = array_fill_keys($months, 0.0);
        foreach ($sales()->whereBetween('created_at', [$now->copy()->startOfYear(), $now->copy()->endOfYear()])->get(['created_at', 'total_price']) as $order) {
            $monthly[$order->created_at->format('F')] += (float) $order->total_price;
        }

        // Every year with sales.
        $yearly = [];
        foreach ($sales()->get(['created_at', 'total_price']) as $order) {
            $year = $order->created_at->format('Y');
            $yearly[$year] = ($yearly[$year] ?? 0) + (float) $order->total_price;
        }
        ksort($yearly);

        $charts = [
            'today' => [
                'labels' => array_map(fn ($h) => Carbon::createFromTime($h)->format('g A'), range(0, 23)),
                'data' => array_map(fn ($v) => round($v, 2), $hourly),
            ],
            'week' => ['labels' => array_map(fn ($d) => substr($d, 0, 3), $daysOfWeek), 'data' => array_map(fn ($v) => round($v, 2), array_values($weekly))],
            'month' => ['labels' => array_map(fn ($m) => substr($m, 0, 3), $months), 'data' => array_map(fn ($v) => round($v, 2), array_values($monthly))],
            'year' => ['labels' => array_map('strval', array_keys($yearly)), 'data' => array_map(fn ($v) => round($v, 2), array_values($yearly))],
        ];

        $topProducts = CustomerOrder::query()
            ->join('orders', 'orders.id', '=', 'customer_orders.order_id')
            ->where('orders.status', '!=', 'pending')
            ->groupBy('customer_orders.item_id')
            ->select('customer_orders.item_id', DB::raw('SUM(customer_orders.quantity) as units'), DB::raw('SUM(customer_orders.total_price) as revenue'))
            ->orderByDesc('units')
            ->limit(8)
            ->get()
            ->each(fn ($row) => $row->setRelation('item', Item::find($row->item_id)));

        return view('admin.sales', compact('kpis', 'charts', 'topProducts'));
    }

    /* ----------------------------------------------------------------- */
    /* Search & settings                                                 */
    /* ----------------------------------------------------------------- */

    public function search(Request $request)
    {
        $term = trim((string) $request->input('q'));

        if ($term === '') {
            return view('admin.search', ['term' => '', 'results' => null]);
        }

        $term = mb_substr($term, 0, 100);

        $results = [
            'orders' => $this->searchOrders(Order::query(), $term)->latest()->limit(6)->get(),
            'products' => Item::search($term)->orderBy('item')->limit(6)->get(),
            'messages' => Contact::where(fn ($q) => $q->where('name', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%")
                ->orWhere('comment', 'like', "%{$term}%"))->latest()->limit(6)->get(),
        ];

        return view('admin.search', ['term' => $term, 'results' => $results]);
    }

    public function searchLatestProduct(Request $request)
    {
        return redirect()->route('product', array_filter(['q' => $request->input('query')]));
    }

    public function searchRecentOrder(Request $request)
    {
        return redirect()->route('orders', array_filter(['q' => $request->input('query')]));
    }

    public function settings()
    {
        return view('admin.settings', ['user' => Auth::user()]);
    }

    /* ----------------------------------------------------------------- */
    /* Helpers                                                           */
    /* ----------------------------------------------------------------- */

    /** Keep only valid filter values (invalid ones are ignored, not errors) and add per_page. */
    private function filters(Request $request, array $rules): array
    {
        $valid = Validator::make($request->query(), $rules + ['per_page' => 'nullable|integer|in:' . implode(',', self::PER_PAGE)])->valid();
        $valid = array_filter($valid, fn ($v) => $v !== null && $v !== '');
        $valid['per_page'] = (int) ($valid['per_page'] ?? self::PER_PAGE[0]);

        return $valid;
    }

    private function searchOrders(Builder $query, string $term): Builder
    {
        $id = preg_match('/^(?:OM-?)?0*(\d+)$/i', trim($term), $m) ? (int) $m[1] : null;

        return $query->where(function ($q) use ($term, $id) {
            $q->where('name', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%")
                ->orWhere('phone', 'like', "%{$term}%")
                ->orWhere('address', 'like', "%{$term}%");
            if ($id) {
                $q->orWhere('id', $id);
            }
        });
    }

    private function sortOrders(Builder $query, string $sort): void
    {
        match ($sort) {
            'oldest' => $query->oldest(),
            'total_desc' => $query->orderByDesc('total_price')->latest(),
            'total_asc' => $query->orderBy('total_price')->latest(),
            'customer' => $query->orderBy('name')->latest(),
            default => $query->latest()->orderByDesc('id'),
        };
    }

    /** Order counts per status (the legacy "process" spelling counts as processed). */
    private function statusCounts(Builder $query): array
    {
        $raw = $query->reorder()->select('status', DB::raw('COUNT(*) as aggregate'))->groupBy('status')->pluck('aggregate', 'status');
        $counts = array_fill_keys(array_keys(self::STATUSES), 0);
        foreach ($raw as $status => $count) {
            $key = $status === 'process' ? 'processed' : $status;
            if (array_key_exists($key, $counts)) {
                $counts[$key] += (int) $count;
            }
        }
        $counts['all'] = (int) $raw->sum();

        return $counts;
    }

    private function statusValues(string $status): array
    {
        return $status === 'processed' ? ['processed', 'process'] : [$status];
    }

    private function percentChange(float $current, float $previous): ?float
    {
        return $previous > 0 ? (($current - $previous) / $previous) * 100 : null;
    }
}
