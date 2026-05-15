<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-5 h-[75vh]">

            <aside class="bg-[#111] border border-[#222] rounded-2xl p-4 overflow-y-auto hidden lg:block">
                <h2 class="text-sm tracking-widest text-gray-500 uppercase mb-4">Partners</h2>
                @foreach ($partners as $p)
                    <a href="{{ route('chat.open', $p) }}"
                       class="flex items-center gap-3 p-3 rounded-xl mb-1 transition {{ $other->id === $p->id ? 'bg-[#0a0a0a] border border-[#4da3ff]' : 'hover:bg-[#0a0a0a]' }}">
                        <div class="w-9 h-9 rounded-full bg-[#4da3ff]/20 border border-[#4da3ff]/40 flex items-center justify-center text-sm font-bold text-[#4da3ff]">
                            {{ strtoupper(substr($p->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="font-medium text-sm truncate">{{ $p->name }}</p>
                            <p class="text-xs text-gray-500 truncate">{{ $p->sport ? ucfirst($p->sport) : '' }}</p>
                        </div>
                    </a>
                @endforeach
            </aside>

            <section class="lg:col-span-3 bg-[#111] border border-[#222] rounded-2xl flex flex-col overflow-hidden">
                <header class="flex items-center gap-3 px-5 py-4 border-b border-[#222]">
                    <div class="w-10 h-10 rounded-full bg-[#4da3ff]/20 border border-[#4da3ff]/40 flex items-center justify-center font-bold text-[#4da3ff]">
                        {{ strtoupper(substr($other->name, 0, 1)) }}
                    </div>
                    <div class="flex-1">
                        <p class="font-semibold">{{ $other->name }}</p>
                        <p class="text-xs text-gray-500">{{ $other->city ?: '-' }}</p>
                    </div>
                    <form method="POST" action="{{ route('chat.clear', $conversation) }}"
                          onsubmit="return confirm('Clear all messages in this chat? This cannot be undone.');">
                        @csrf @method('DELETE')
                        <button class="px-3 py-2 text-xs uppercase tracking-wider rounded-xl border border-[#333] hover:border-red-500 hover:text-red-400 transition">Clear chat</button>
                    </form>
                </header>

                <div id="messages" class="flex-1 overflow-y-auto p-5 space-y-3">
                    @foreach ($messages as $m)
                        @php $mine = $m->sender_id === auth()->id(); @endphp
                        <div class="group flex {{ $mine ? 'justify-end' : 'justify-start' }} items-center gap-2" data-message-id="{{ $m->id }}">
                            @if ($mine)
                                <button type="button"
                                    data-delete-url="{{ route('chat.messages.destroy', [$conversation, $m]) }}"
                                    class="msg-delete opacity-0 group-hover:opacity-100 transition text-gray-500 hover:text-red-400 text-xs px-2"
                                    title="Delete for everyone">&times;</button>
                            @endif
                            <div class="max-w-[75%] px-4 py-2 rounded-2xl text-sm {{ $mine ? 'bg-[#4da3ff] text-white' : 'bg-[#0a0a0a] border border-[#222]' }}">
                                {{ $m->body }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <form id="message-form" class="border-t border-[#222] p-4 flex gap-2"
                      data-action="{{ route('chat.messages.store', $conversation) }}">
                    @csrf
                    <input type="text" name="body" id="message-input" autocomplete="off" required maxlength="2000"
                        class="flex-1 bg-[#0a0a0a] border border-[#222] rounded-xl px-4 py-2 text-sm text-white placeholder-gray-500 focus:border-[#4da3ff] focus:outline-none"
                        placeholder="Type a message..." />
                    <button class="px-5 py-2 rounded-xl bg-[#4da3ff] hover:bg-[#2f8fff] transition text-sm">Send</button>
                </form>
            </section>
        </div>
    </div>

    @push('scripts')
    <script>
        (function () {
            const meId = {{ auth()->id() }};
            const conversationId = {{ $conversation->id }};
            const messagesEl = document.getElementById('messages');
            const form = document.getElementById('message-form');
            const input = document.getElementById('message-input');
            const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            function scrollBottom() {
                messagesEl.scrollTop = messagesEl.scrollHeight;
            }

            function appendMessage(id, body, mine) {
                const wrap = document.createElement('div');
                wrap.className = 'group flex items-center gap-2 ' + (mine ? 'justify-end' : 'justify-start');
                if (id) wrap.dataset.messageId = id;

                if (mine && id) {
                    const del = document.createElement('button');
                    del.type = 'button';
                    del.className = 'msg-delete opacity-0 group-hover:opacity-100 transition text-gray-500 hover:text-red-400 text-xs px-2';
                    del.title = 'Delete for everyone';
                    del.textContent = '×';
                    del.dataset.deleteUrl = '/chat/' + conversationId + '/messages/' + id;
                    wrap.appendChild(del);
                }

                const bubble = document.createElement('div');
                bubble.className = 'max-w-[75%] px-4 py-2 rounded-2xl text-sm ' +
                    (mine ? 'bg-[#4da3ff] text-white' : 'bg-[#0a0a0a] border border-[#222]');
                bubble.textContent = body;
                wrap.appendChild(bubble);
                messagesEl.appendChild(wrap);
                scrollBottom();
            }

            scrollBottom();

            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                const body = input.value.trim();
                if (!body) return;
                input.value = '';

                try {
                    const res = await fetch(form.dataset.action, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body: JSON.stringify({ body }),
                    });
                    if (res.ok) {
                        const data = await res.json();
                        appendMessage(data.id, data.body, true);
                    } else {
                        input.value = body;
                    }
                } catch (err) {
                    input.value = body;
                }
            });

            messagesEl.addEventListener('click', async function (e) {
                const btn = e.target.closest('.msg-delete');
                if (!btn) return;
                if (!confirm('Delete this message for everyone?')) return;
                const url = btn.dataset.deleteUrl;
                const wrap = btn.closest('[data-message-id]');
                try {
                    const res = await fetch(url, {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    });
                    if (res.ok && wrap) wrap.remove();
                } catch (err) { /* noop */ }
            });

            if (window.Echo) {
                window.Echo.private('conversation.' + conversationId)
                    .listen('MessageSent', (e) => {
                        if (e && e.sender_id !== meId) {
                            appendMessage(e.id, e.body, false);
                        }
                    });
            }
        })();
    </script>
    @endpush
</x-app-layout>
