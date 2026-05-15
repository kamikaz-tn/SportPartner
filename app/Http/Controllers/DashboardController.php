<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\PartnerRequest;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        $pendingIncoming = PartnerRequest::where('receiver_id', $user->id)
            ->where('status', 'pending')->count();

        $acceptedPartners = PartnerRequest::where('status', 'accepted')
            ->where(function ($q) use ($user) {
                $q->where('sender_id', $user->id)->orWhere('receiver_id', $user->id);
            })->count();

        $unreadMessages = Message::whereHas('conversation', function ($q) use ($user) {
                $q->where('user_one_id', $user->id)->orWhere('user_two_id', $user->id);
            })
            ->where('sender_id', '!=', $user->id)
            ->whereNull('read_at')
            ->count();

        return view('dashboard', compact('pendingIncoming', 'acceptedPartners', 'unreadMessages'));
    }
}
