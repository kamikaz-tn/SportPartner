<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\PartnerRequest;
use App\Models\User;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $partners = $this->partners($user);

        $conversations = Conversation::with('latestMessage')
            ->where('user_one_id', $user->id)
            ->orWhere('user_two_id', $user->id)
            ->get();

        return view('chat.index', compact('partners', 'conversations', 'user'));
    }

    public function open(Request $request, User $user)
    {
        $me = $request->user();
        abort_if($me->id === $user->id, 403);

        $blocked = PartnerRequest::where('status', 'blocked')
            ->where(function ($q) use ($me, $user) {
                $q->where(function ($s) use ($me, $user) {
                    $s->where('sender_id', $me->id)->where('receiver_id', $user->id);
                })->orWhere(function ($s) use ($me, $user) {
                    $s->where('sender_id', $user->id)->where('receiver_id', $me->id);
                });
            })->exists();

        abort_if($blocked, 403, 'Blocked.');

        $accepted = PartnerRequest::where('status', 'accepted')
            ->where(function ($q) use ($me, $user) {
                $q->where(function ($s) use ($me, $user) {
                    $s->where('sender_id', $me->id)->where('receiver_id', $user->id);
                })->orWhere(function ($s) use ($me, $user) {
                    $s->where('sender_id', $user->id)->where('receiver_id', $me->id);
                });
            })->exists();

        abort_unless($accepted, 403, 'Not partners.');

        $conversation = Conversation::between($me, $user);
        return redirect()->route('chat.show', $conversation);
    }

    public function show(Request $request, Conversation $conversation)
    {
        abort_unless($conversation->hasParticipant($request->user()), 403);

        $messages = $conversation->messages()->with('sender')->get();
        $other = $conversation->otherUser($request->user());
        $partners = $this->partners($request->user());

        $conversations = Conversation::with('latestMessage')
            ->where('user_one_id', $request->user()->id)
            ->orWhere('user_two_id', $request->user()->id)
            ->get();

        return view('chat.show', compact('conversation', 'messages', 'other', 'partners', 'conversations'));
    }

    public function store(Request $request, Conversation $conversation)
    {
        abort_unless($conversation->hasParticipant($request->user()), 403);

        $data = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $message = $conversation->messages()->create([
            'sender_id' => $request->user()->id,
            'body' => $data['body'],
        ]);

        $message->load('sender');

        broadcast(new MessageSent($message))->toOthers();

        if ($request->wantsJson()) {
            return response()->json([
                'id' => $message->id,
                'body' => $message->body,
                'sender_id' => $message->sender_id,
                'sender_name' => $message->sender->name,
                'created_at' => $message->created_at->toIso8601String(),
            ]);
        }

        return back();
    }

    public function destroyMessage(Request $request, Conversation $conversation, Message $message)
    {
        abort_unless($conversation->hasParticipant($request->user()), 403);
        abort_unless($message->conversation_id === $conversation->id, 404);
        abort_unless($message->sender_id === $request->user()->id, 403);

        $message->delete();

        if ($request->wantsJson()) {
            return response()->json(['deleted' => true]);
        }
        return back()->with('status', 'Message deleted.');
    }

    public function clear(Request $request, Conversation $conversation)
    {
        abort_unless($conversation->hasParticipant($request->user()), 403);
        $conversation->messages()->delete();
        return back()->with('status', 'Chat cleared.');
    }

    private function partners(User $user)
    {
        $partnerIds = PartnerRequest::where('status', 'accepted')
            ->where(function ($q) use ($user) {
                $q->where('sender_id', $user->id)->orWhere('receiver_id', $user->id);
            })->get()->map(function ($r) use ($user) {
                return $r->sender_id === $user->id ? $r->receiver_id : $r->sender_id;
            })->unique()->values();

        return User::whereIn('id', $partnerIds)->get();
    }
}
