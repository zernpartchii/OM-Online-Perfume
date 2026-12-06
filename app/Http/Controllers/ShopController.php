<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\NewsletterSubscriber;
use App\Models\Review;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShopController extends Controller
{
    public function home()
    {
        $base = fn () => Item::query()->withRatings();

        $featured = $base()->where('is_featured', true)->latest()->take(8)->get();
        $newArrivals = $base()->latest()->take(8)->get();
        $exclusive = $base()->where('is_exclusive', true)->latest()->take(4)->get();
        $offers = $base()->onSale()->latest()->take(4)->get();

        $bestSellers = $base()
            ->withSum('customerOrders as units_sold', 'quantity')
            ->orderByDesc('units_sold')
            ->take(8)
            ->get()
            ->filter(fn ($item) => (int) $item->units_sold > 0)
            ->values();

        $collections = [];
        foreach (config('shop.genders') as $key => $label) {
            $collections[$key] = [
                'label' => $label,
                'items' => $base()->where('gender', $key)->latest()->take(4)->get(),
                'count' => Item::where('gender', $key)->count(),
            ];
        }

        $brands = Item::whereNotNull('brand')->where('brand', '!=', '')
            ->selectRaw('brand, COUNT(*) as total')
            ->groupBy('brand')
            ->orderByDesc('total')
            ->orderBy('brand')
            ->take(12)
            ->get();

        $hero = $featured->first() ?? $newArrivals->first();

        $stats = [
            'fragrances' => Item::count(),
            'brands' => Item::whereNotNull('brand')->where('brand', '!=', '')->distinct()->count('brand'),
            'families' => Item::whereNotNull('fragrance_family')->distinct()->count('fragrance_family'),
        ];

        return view('shop.home', compact(
            'featured', 'newArrivals', 'exclusive', 'offers', 'bestSellers', 'collections', 'brands', 'hero', 'stats'
        ));
    }

    public function catalog(Request $request)
    {
        // Accept single values (?gender=men) as well as arrays (?gender[]=men).
        foreach (['brand', 'gender', 'family', 'concentration', 'size'] as $key) {
            if (is_scalar($request->query($key)) && $request->query($key) !== '') {
                $request->merge([$key => [$request->query($key)]]);
            }
        }

        $filters = $request->validate([
            'q' => 'nullable|string|max:100',
            'brand' => 'nullable|array',
            'brand.*' => 'string|max:100',
            'gender' => 'nullable|array',
            'gender.*' => 'string|in:' . implode(',', array_keys(config('shop.genders'))),
            'family' => 'nullable|array',
            'family.*' => 'string|max:50',
            'concentration' => 'nullable|array',
            'concentration.*' => 'string|max:20',
            'size' => 'nullable|array',
            'size.*' => 'integer|min:1',
            'rating' => 'nullable|integer|min:1|max:5',
            'min_price' => 'nullable|numeric|min:0',
            'max_price' => 'nullable|numeric|min:0',
            'availability' => 'nullable|in:in_stock',
            'collection' => 'nullable|in:featured,exclusive,offers,new',
            'sort' => 'nullable|in:featured,newest,price_asc,price_desc,popular,rating',
        ]);

        $query = Item::query()->withRatings()->search($filters['q'] ?? null);

        $this->applyFilters($query, $filters);

        match ($filters['sort'] ?? 'featured') {
            'newest' => $query->latest()->orderByDesc('id'),
            'price_asc' => $query->orderBy('price')->orderBy('id'),
            'price_desc' => $query->orderByDesc('price')->orderBy('id'),
            'popular' => $query->withSum('customerOrders as units_sold', 'quantity')->orderByDesc('units_sold')->orderByDesc('id'),
            'rating' => $query->orderByDesc('reviews_avg_rating')->orderByDesc('reviews_count')->orderByDesc('id'),
            default => $query->orderByDesc('is_featured')->orderByDesc('is_exclusive')->latest()->orderByDesc('id'),
        };

        $items = $query->paginate(config('shop.per_page', 12))->withQueryString();

        $facets = [
            'brands' => Item::whereNotNull('brand')->where('brand', '!=', '')->distinct()->orderBy('brand')->pluck('brand'),
            'families' => Item::whereNotNull('fragrance_family')->where('fragrance_family', '!=', '')->distinct()->orderBy('fragrance_family')->pluck('fragrance_family'),
            'concentrations' => Item::whereNotNull('concentration')->distinct()->pluck('concentration')
                ->sortBy(fn ($c) => array_search($c, array_keys(config('shop.concentrations'))))->values(),
            'sizes' => Item::whereNotNull('size_ml')->distinct()->orderBy('size_ml')->pluck('size_ml'),
            'genders' => Item::whereNotNull('gender')->distinct()->pluck('gender'),
            'price_min' => (float) Item::min('price'),
            'price_max' => (float) Item::max('price'),
        ];

        $activeCount = collect($filters)->except(['sort', 'q'])->filter(fn ($v) => $v !== null && $v !== [] && $v !== '')->count();

        return view('shop.catalog', compact('items', 'filters', 'facets', 'activeCount'));
    }

    private function applyFilters(Builder $query, array $filters): void
    {
        if (!empty($filters['brand'])) {
            $query->whereIn('brand', $filters['brand']);
        }
        if (!empty($filters['gender'])) {
            $query->whereIn('gender', $filters['gender']);
        }
        if (!empty($filters['family'])) {
            $query->whereIn('fragrance_family', $filters['family']);
        }
        if (!empty($filters['concentration'])) {
            $query->whereIn('concentration', $filters['concentration']);
        }
        if (!empty($filters['size'])) {
            $query->whereIn('size_ml', $filters['size']);
        }
        if (isset($filters['min_price']) && $filters['min_price'] !== null) {
            $query->where('price', '>=', $filters['min_price']);
        }
        if (isset($filters['max_price']) && $filters['max_price'] !== null) {
            $query->where('price', '<=', $filters['max_price']);
        }
        if (!empty($filters['rating'])) {
            $query->whereRaw('(select avg(r.rating) from reviews r where r.item_id = items.id) >= ?', [(int) $filters['rating']]);
        }
        if (($filters['availability'] ?? null) === 'in_stock') {
            $query->where('qty', '>', 0);
        }
        match ($filters['collection'] ?? null) {
            'featured' => $query->where('is_featured', true),
            'exclusive' => $query->where('is_exclusive', true),
            'offers' => $query->onSale(),
            'new' => $query->where('created_at', '>=', now()->subDays(60)),
            default => null,
        };
    }

    public function show(Item $item)
    {
        $item->loadAvg('reviews', 'rating')->loadCount('reviews');

        $reviews = Review::with('user:id,name')
            ->where('item_id', $item->id)
            ->latest()
            ->get();

        $distribution = [];
        for ($star = 5; $star >= 1; $star--) {
            $distribution[$star] = $reviews->where('rating', $star)->count();
        }

        // Other bottle sizes of the same perfume are stored as separate products.
        $variants = Item::where('item', $item->item)
            ->where(fn ($q) => $item->brand ? $q->where('brand', $item->brand) : $q->whereNull('brand'))
            ->whereNotNull('size_ml')
            ->orderBy('size_ml')
            ->get(['id', 'item', 'size_ml', 'price', 'qty', 'concentration']);
        if ($variants->count() < 2) {
            $variants = collect();
        }

        $related = Item::withRatings()
            ->where('id', '!=', $item->id)
            ->where(function ($q) use ($item) {
                $q->when($item->fragrance_family, fn ($q) => $q->orWhere('fragrance_family', $item->fragrance_family))
                    ->when($item->gender, fn ($q) => $q->orWhere('gender', $item->gender))
                    ->when($item->brand, fn ($q) => $q->orWhere('brand', $item->brand));
            })
            ->latest()
            ->take(4)
            ->get();
        if ($related->isEmpty()) {
            $related = Item::withRatings()->where('id', '!=', $item->id)->latest()->take(4)->get();
        }

        $user = Auth::user();
        $userReview = $user ? $reviews->firstWhere('user_id', $user->id) : null;
        $canReview = $user && !$user->isAdmin() && $user->hasReceived($item);
        $inWishlist = $user ? $user->wishlists()->where('item_id', $item->id)->exists() : false;

        return view('shop.product', compact(
            'item', 'reviews', 'distribution', 'variants', 'related', 'userReview', 'canReview', 'inWishlist'
        ));
    }

    public function about()
    {
        return view('shop.about');
    }

    public function contact()
    {
        return view('shop.contact');
    }

    public function subscribe(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email:rfc|max:255',
        ], [], ['email' => 'email address']);

        $subscriber = NewsletterSubscriber::firstOrCreate(['email' => strtolower(trim($data['email']))]);

        $message = $subscriber->wasRecentlyCreated
            ? 'Thank you — you are now subscribed.'
            : 'This email address is already subscribed.';

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $message]);
        }

        return back()->with('success', $message);
    }

    /** Legacy search routes now open the catalog. */
    public function legacySearch(Request $request)
    {
        return redirect()->route('shop.catalog', array_filter(['q' => $request->input('query')]));
    }
}
