<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use App\Models\DealProduct;
use Illuminate\Http\Request;

class DealProductController extends Controller
{
    public function store(Request $request, Deal $deal)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0',
        ]);

        DealProduct::create([
            'deal_id' => $deal->id,
            ...$validated,
        ]);

        return back()->with('success', 'Produto adicionado.');
    }

    public function destroy(Deal $deal, DealProduct $dealProduct)
    {
        if ($dealProduct->deal_id !== $deal->id) {
            abort(404);
        }

        $dealProduct->delete();
        return back()->with('success', 'Produto removido.');
    }
}
