<div id="chat-container" class="flex flex-col h-[500px] border border-surface-container-high rounded-xl bg-white overflow-hidden" data-group-id="{{ $group->id }}">
    <div id="messages" class="flex-grow overflow-y-auto p-4 space-y-4">
        @foreach($group->messages()->with('user')->get() as $message)
            <div class="flex {{ $message->user_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                <div class="max-w-[70%] {{ $message->user_id === auth()->id() ? 'bg-primary text-on-primary' : 'bg-surface-container-low text-on-surface' }} rounded-2xl p-3 shadow-sm">
                    <p class="text-xs font-semibold mb-1 opacity-70">{{ $message->user->name }}</p>
                    <p class="text-sm">{{ $message->message }}</p>
                    <p class="text-[10px] mt-1 opacity-50 text-right">{{ $message->created_at->format('H:i') }}</p>
                </div>
            </div>
        @endforeach
    </div>
    <div class="p-4 border-t">
        <form id="chat-form" class="flex gap-2">
            @csrf
            <input type="text" id="message-input" class="flex-grow border rounded-full px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary" placeholder="Ketik pesan..." required>
            <button type="submit" class="bg-primary text-white rounded-full p-2 hover:bg-primary-hover">
                <span class="material-symbols-outlined">send</span>
            </button>
        </form>
    </div>
</div>

<script>
    const container = document.getElementById('chat-container');
    const messages = document.getElementById('messages');
    const form = document.getElementById('chat-form');
    const input = document.getElementById('message-input');
    const groupId = container.dataset.groupId;

    messages.scrollTop = messages.scrollHeight;

    window.Echo.private('chat.' + groupId)
        .listen('MessageSent', (e) => {
            appendMessage(e.message, false);
        });

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        const msg = input.value;
        axios.post('/collaboration/' + groupId + '/messages', { message: msg })
            .then(res => {
                appendMessage(res.data.message, true);
                input.value = '';
            });
    });

    function appendMessage(msg, isMe) {
        const div = document.createElement('div');
        div.className = 'flex ' + (isMe ? 'justify-end' : 'justify-start');
        div.innerHTML = `
            <div class="max-w-[70%] ${isMe ? 'bg-primary text-on-primary' : 'bg-surface-container-low text-on-surface'} rounded-2xl p-3 shadow-sm">
                <p class="text-xs font-semibold mb-1 opacity-70">${msg.user.name}</p>
                <p class="text-sm">${msg.message}</p>
                <p class="text-[10px] mt-1 opacity-50 text-right">Baru saja</p>
            </div>
        `;
        messages.appendChild(div);
        messages.scrollTop = messages.scrollHeight;
    }
</script>
