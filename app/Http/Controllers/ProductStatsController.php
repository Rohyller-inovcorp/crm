<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductStatsController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['date_from', 'date_to', 'stage', 'owner_id']);

        $query = \DB::table('deal_products as dp')
            ->join('products as p', 'p.id', '=', 'dp.product_id')
            ->join('deals as d', 'd.id', '=', 'dp.deal_id')
            ->select(
                'p.id',
                'p.name',
                \DB::raw('SUM(dp.quantity) as total_units'),
                \DB::raw('SUM(dp.quantity * dp.unit_price) as total_value')
            )
            ->groupBy('p.id', 'p.name');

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

        $stats = $query->orderByDesc('total_units')->get();

        $users = \App\Models\User::select('id', 'name')
            ->where('tenant_id', Auth::user()->tenant_id)
            ->orderBy('name')
            ->get();

        return inertia('Products/Stats', [
            'stats' => $stats,
            'filters' => $filters,
            'users' => $users,
            'stages' => ['lead', 'proposta', 'negociacao', 'follow_up', 'ganho', 'perdido'],
        ]);
    }

    public function export(Request $request)
    {
        $filters = $request->only(['date_from', 'date_to', 'stage', 'owner_id']);

        $query = \DB::table('deal_products as dp')
            ->join('products as p', 'p.id', '=', 'dp.product_id')
            ->join('deals as d', 'd.id', '=', 'dp.deal_id')
            ->select(
                'p.name as product',
                \DB::raw('SUM(dp.quantity) as total_units'),
                \DB::raw('SUM(dp.quantity * dp.unit_price) as total_value')
            )
            ->groupBy('p.name');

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

        $rows = $query->orderByDesc('total_units')->get();

        $filename = 'product_stats.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Product', 'Total Units', 'Total Value']);
            foreach ($rows as $row) {
                fputcsv($out, [$row->product, $row->total_units, number_format($row->total_value, 2, '.', '')]);
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }
}
