<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index()
    {
        $filters = request()->only(['search']);

        $products = Product::query()
            ->when($filters['search'] ?? null, fn ($q, $v) => $q->where('name', 'like', "%{$v}%"))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return inertia('Products/Index', [
            'products' => $products,
            'filters' => $filters,
        ]);
    }

    public function create()
    {
        return inertia('Products/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|max:255',
            'price' => 'nullable|numeric|min:0',
        ]);

        Product::create([
            ...$validated,
            'tenant_id' => Auth::user()->tenant_id,
        ]);

        return redirect()->route('products.index');
    }

    public function show(Product $product)
    {
        $filters = request()->only(['date_from', 'date_to', 'stage', 'owner_id']);

        $query = \DB::table('deal_products as dp')
            ->join('deals as d', 'd.id', '=', 'dp.deal_id')
            ->where('dp.product_id', $product->id)
            ->select(
                'd.id',
                'd.title',
                'd.stage',
                'd.owner_id',
                'dp.quantity',
                'dp.unit_price',
                \DB::raw('(dp.quantity * dp.unit_price) as total_value'),
                'd.created_at'
            );

        if (!empty($filters['date_from'])) {
            $query->whereDate('d.created_at', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->whereDate('d.created_at', '<=', $filters['date_to']);
        }
        if (!empty($filters['stage']) && $filters['stage'] !== 'all') {
            $query->where('d.stage', $filters['stage']);
        }
        if (!empty($filters['owner_id']) && $filters['owner_id'] !== 'all') {
            $query->where('d.owner_id', $filters['owner_id']);
        }

        $deals = $query->orderByDesc('d.created_at')->get();

        $users = \App\Models\User::select('id', 'name')
            ->where('tenant_id', Auth::user()->tenant_id)
            ->orderBy('name')
            ->get();

        return inertia('Products/Show', [
            'product' => $product,
            'deals' => $deals,
            'filters' => $filters,
            'users' => $users,
            'stages' => ['lead', 'proposta', 'negociacao', 'follow_up', 'ganho', 'perdido'],
        ]);
    }

    public function edit(Product $product)
    {
        return inertia('Products/Edit', [
            'product' => $product,
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|max:255',
            'price' => 'nullable|numeric|min:0',
        ]);

        $product->update($validated);
        return redirect()->route('products.index');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return response()->noContent();
    }
}
