<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Listing;

class ApprovalController extends Controller
{
    public function index()
    {
        $pending = Listing::with('owner', 'photos')
            ->where('status', 'pending')
            ->latest()
            ->paginate(15);

        return view('admin.approvals', compact('pending'));
    }

    public function approve(Listing $listing)
    {
        $listing->update(['status' => 'approved']);
        return back()->with('success', "Listing '{$listing->title}' approved.");
    }

    public function reject(Listing $listing)
    {
        $listing->update(['status' => 'rejected']);
        return back()->with('success', "Listing '{$listing->title}' rejected.");
    }
}