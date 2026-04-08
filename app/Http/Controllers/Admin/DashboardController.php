<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\URegister;
use App\Models\Auctions;
use App\Models\Bid;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = URegister::count();

        $totalAuctions = Auctions::count();

       $activeAuctions = Auctions::where('status', 1)->count();

        $totalBids = Bid::count();

        $recentBids = Bid::with(['user', 'auction.product'])
                        ->latest()
                        ->take(5)
                        ->get();

        return view('admin.dashboard.index', compact(
            'totalUsers',
            'totalAuctions',
            'activeAuctions',
            'totalBids',
            'recentBids'
        ));
    }
}
