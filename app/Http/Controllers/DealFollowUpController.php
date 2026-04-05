<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use App\Services\DealFollowUpService;
use Illuminate\Support\Facades\Auth;

class DealFollowUpController extends Controller
{
    public function cancel(Deal $deal)
    {
        app(DealFollowUpService::class)->stop($deal, 'canceled', Auth::user());
        return back()->with('success', 'Follow up cancelado.');
    }

    public function responded(Deal $deal)
    {
        app(DealFollowUpService::class)->stop($deal, 'responded', Auth::user());
        return back()->with('success', 'Follow up encerrado (cliente respondeu).');
    }
}
