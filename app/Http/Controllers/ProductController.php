<?php

namespace App\Http\Controllers;

use App\Models\Analytic;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Product;
use App\Services\AnalyticsService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    public function index(Request $request, AnalyticsService $analytics): Response
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'sort' => ['nullable', 'in:newest,price_asc,price_desc,name'],
            'in_stock' => ['nullable', 'boolean'],
            'format' => ['nullable', 'string', 'max:30'],
        ]);

        $query = Product::query()->active()->with('category');

        $query->search($filters['q'] ?? null);

        if (! empty($filters['category'])) {
            $query->whereHas('category', fn (Builder $query) => $query->where('slug', $filters['category']));
        }

        if (isset($filters['min_price'])) {
            $query->where('price', '>=', $filters['min_price']);
        }

        if (isset($filters['max_price'])) {
            $query->where('price', '<=', $filters['max_price']);
        }

        if (! empty($filters['in_stock'])) {
            $query->where('stock', '>', 0);
        }

        if (! empty($filters['format'])) {
            $query->where('format', $filters['format']);
        }

        match ($filters['sort'] ?? 'newest') {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'name' => $query->orderBy('name'),
            default => $query->latest(),
        };

        $activeFilters = array_filter([
            'q' => isset($filters['q']) ? trim((string) $filters['q']) : null,
            'category' => $filters['category'] ?? null,
            'min_price' => $filters['min_price'] ?? null,
            'max_price' => $filters['max_price'] ?? null,
            'sort' => ($filters['sort'] ?? 'newest') !== 'newest' ? $filters['sort'] : null,
            'in_stock' => $filters['in_stock'] ?? null,
            'format' => $filters['format'] ?? null,
        ], static fn (mixed $value): bool => $value !== null && $value !== '' && $value !== false);

        $products = $query->paginate(12)->withQueryString();

        if ($activeFilters !== []) {
            $analytics->track(Analytic::KEY_CATALOG_SEARCHED, [
                'term' => $activeFilters['q'] ?? null,
                'filters' => $activeFilters,
                'page' => $products->currentPage(),
                'results' => $products->total(),
            ]);
        } else {
            $analytics->track(Analytic::KEY_CATALOG_VIEWED, [
                'page' => $products->currentPage(),
                'results' => $products->total(),
            ]);
        }

        return Inertia::render('products/Index', [
            'products' => $products,
            'categories' => Category::query()
                ->whereHas('products', fn (Builder $query) => $query->active())
                ->withCount(['products' => fn (Builder $query) => $query->active()])
                ->orderBy('position')
                ->get(),
            'formats' => Product::query()->active()->distinct()->orderBy('format')->pluck('format'),
            'filters' => $activeFilters,
        ]);
    }

    public function show(Request $request, Product $product, AnalyticsService $analytics): Response
    {
        abort_unless($product->is_active, 404);

        $analytics->track(Analytic::KEY_PRODUCT_VIEWED, [
            'name' => $product->name,
            'artist' => $product->artist,
            'price' => (float) $product->price,
        ], $product);

        $cartQuantity = 0;

        if ($request->user()) {
            $cartQuantity = (int) Cart::forUser($request->user())
                ->items()
                ->where('product_id', $product->id)
                ->value('quantity');
        }

        return Inertia::render('products/Show', [
            'product' => $product->load('category'),
            'related' => Product::query()
                ->active()
                ->with('category')
                ->whereKeyNot($product->id)
                ->when($product->category_id, fn (Builder $query) => $query->where('category_id', $product->category_id))
                ->take(4)
                ->get(),
            'cartQuantity' => $cartQuantity,
        ]);
    }
}
