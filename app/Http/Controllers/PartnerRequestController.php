<?php

namespace App\Http\Controllers;

use App\Models\PartnerRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PartnerRequestController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $incoming = PartnerRequest::with('sender')
            ->where('receiver_id', $user->id)
            ->where('status', 'pending')
            ->latest()->get();

        $sent = PartnerRequest::with('receiver')
            ->where('sender_id', $user->id)
            ->whereIn('status', ['pending', 'declined'])
            ->latest()->get();

        $accepted = PartnerRequest::with(['sender', 'receiver'])
            ->where('status', 'accepted')
            ->where(function ($q) use ($user) {
                $q->where('sender_id', $user->id)->orWhere('receiver_id', $user->id);
            })->latest()->get();

        $blocked = PartnerRequest::with(['sender', 'receiver'])
            ->where('status', 'blocked')
            ->where('sender_id', $user->id)
            ->latest()->get();

        return view('partners.index', compact('incoming', 'sent', 'accepted', 'blocked'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'receiver_id' => ['required', 'exists:users,id'],
        ]);

        $senderId = $request->user()->id;
        $receiverId = (int) $data['receiver_id'];

        if ($senderId === $receiverId) {
            return back()->withErrors(['receiver_id' => 'Cannot request yourself.']);
        }

        $existing = PartnerRequest::where(function ($q) use ($senderId, $receiverId) {
            $q->where('sender_id', $senderId)->where('receiver_id', $receiverId);
        })->orWhere(function ($q) use ($senderId, $receiverId) {
            $q->where('sender_id', $receiverId)->where('receiver_id', $senderId);
        })->first();

        if ($existing && $existing->status === 'blocked') {
            return back()->with('status', 'Cannot send a request to this user.');
        }

        if ($existing) {
            return back()->with('status', 'Request already exists.');
        }

        PartnerRequest::create([
            'sender_id' => $senderId,
            'receiver_id' => $receiverId,
            'status' => 'pending',
        ]);

        return back()->with('status', 'Request sent.');
    }

    public function accept(Request $request, PartnerRequest $partnerRequest)
    {
        abort_unless($partnerRequest->receiver_id === $request->user()->id, 403);
        abort_if($partnerRequest->status === 'blocked', 403);
        $partnerRequest->update(['status' => 'accepted']);
        return back()->with('status', 'Request accepted.');
    }

    public function decline(Request $request, PartnerRequest $partnerRequest)
    {
        abort_unless($partnerRequest->receiver_id === $request->user()->id, 403);
        abort_if($partnerRequest->status === 'blocked', 403);
        $partnerRequest->update(['status' => 'declined']);
        return back()->with('status', 'Request declined.');
    }

    public function destroy(Request $request, PartnerRequest $partnerRequest)
    {
        abort_unless(
            $partnerRequest->sender_id === $request->user()->id || $partnerRequest->receiver_id === $request->user()->id,
            403
        );
        abort_if($partnerRequest->status === 'blocked', 403);
        $partnerRequest->delete();
        return back()->with('status', 'Partner removed.');
    }

    public function block(Request $request, User $user)
    {
        $me = $request->user();
        abort_if($me->id === $user->id, 403);

        PartnerRequest::where(function ($q) use ($me, $user) {
            $q->where('sender_id', $me->id)->where('receiver_id', $user->id);
        })->orWhere(function ($q) use ($me, $user) {
            $q->where('sender_id', $user->id)->where('receiver_id', $me->id);
        })->delete();

        PartnerRequest::create([
            'sender_id' => $me->id,
            'receiver_id' => $user->id,
            'status' => 'blocked',
        ]);

        return back()->with('status', 'User blocked.');
    }

    public function unblock(Request $request, PartnerRequest $partnerRequest)
    {
        abort_unless(
            $partnerRequest->status === 'blocked' && $partnerRequest->sender_id === $request->user()->id,
            403
        );
        $partnerRequest->delete();
        return back()->with('status', 'User unblocked.');
    }
}
