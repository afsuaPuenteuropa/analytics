<?php

namespace App\Http\Controllers;

use App\Models\Analytic;
use App\Models\Category;
use App\Models\Product;
use App\Services\AnalyticsService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(Request $request, AnalyticsService $analytics): Response
    {
        $analytics->track(Analytic::KEY_PAGE_VIEWED, ['page' => 'home']);

        return Inertia::render('Home', [
            'categories' => Category::query()
                ->whereHas('products', fn (Builder $query) => $query->active())
                ->withCount(['products' => fn (Builder $query) => $query->active()])
                ->orderBy('position')
                ->get(),
            'featured' => Product::query()
                ->active()
                ->with('category')
                ->where('is_featured', true)
                ->latest()
                ->take(4)
                ->get(),
            'latest' => Product::query()
                ->active()
                ->with('category')
                ->latest()
                ->take(8)
                ->get(),
        ]);
    }
}
