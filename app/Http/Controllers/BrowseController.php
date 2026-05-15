<?php

namespace App\Http\Controllers;

use App\Models\PartnerRequest;
use App\Models\User;
use Illuminate\Http\Request;

class BrowseController extends Controller
{
    public function index(Request $request)
    {
        $me = $request->user();

        $blockedIds = PartnerRequest::where('status', 'blocked')
            ->where(function ($q) use ($me) {
                $q->where('sender_id', $me->id)->orWhere('receiver_id', $me->id);
            })
            ->get()
            ->map(fn ($r) => $r->sender_id === $me->id ? $r->receiver_id : $r->sender_id)
            ->all();

        $query = User::query()
            ->where('id', '!=', $me->id)
            ->whereNotIn('id', $blockedIds);

        if ($request->filled('sport')) {
            $query->where('sport', $request->string('sport'));
        }
        if ($request->filled('level')) {
            $query->where('level', $request->string('level'));
        }
        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->string('city') . '%');
        }

        $users = $query->latest()->paginate(12)->withQueryString();

        return view('browse.index', [
            'users' => $users,
            'filters' => $request->only(['sport', 'level', 'city']),
        ]);
    }
}
