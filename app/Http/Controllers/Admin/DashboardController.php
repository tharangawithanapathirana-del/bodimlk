<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\Report;
use App\Models\User;
use App\Models\VisitRequest;

class DashboardController extends Controller
{
    public function index()
    {
        $counts = [
            'users' => User::count(),
            'listings' => Listing::count(),
            'pending' => Listing::where('status', 'pending')->count(),
            'requests' => VisitRequest::count(),
            'open_reports' => Report::where('status', 'open')->count(),
        ];

        return view('admin.dashboard', compact('counts'));
    }
}