<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\VisitRequest;

class IncomingRequestController extends Controller
{
    public function index()
    {
        $requests = VisitRequest::whereHas('listing', fn($q) => $q->where('user_id', auth()->id()))
            ->with('seeker', 'listing')
            ->latest()
            ->paginate(10);

        return view('owner.incoming-requests', compact('requests'));
    }

    public function update(VisitRequest $visitRequest, string $action)
    {
        
        abort_if($visitRequest->listing->user_id !== auth()->id(), 403);
        abort_unless(in_array($action, ['accepted', 'rejected']), 422);

        
        abort_if($visitRequest->status !== 'pending', 422);

        $visitRequest->update(['status' => $action]);

        return back()->with('success', "Request {$action}.");
    }
}