@extends(auth()->id() == $conversation->seller_id ? 'layouts.seller' : 'customer.layouts.account')

@section('title', 'Percakapan | Downstairs')
@section('heading', 'Chat Toko')
@section('breadcrumb', 'Chat Toko')
@section('page-title', 'Chat Toko')

@section('content')
<style>
.chat-room {
    background: white;
    border: 1px solid #EEE9DE;
    border-radius: 18px;
    overflow: hidden;
}
.chat-room-header {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 18px 20px;
    background: #FFF9EF;
    border-bottom: 1px solid #EEE9DE;
}
.chat-room-avatar {
    width: 45px;
    height: 45px;
    border-radius: 14px;
    background: #A7C7E4;
    display: grid;
    place-items: center;
    font-weight: 700;
    color: #293321;
}
.chat-room-header h3 {
    font-size: 15px;
    color: #293321;
}
.chat-room-header p {
    font-size: 11px;
    color: #85877D;
    margin-top: 3px;
}
.chat-room-messages {
    padding: 22px;
    min-height: 350px;
    max-height: 550px;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 13px;
    background: #FFFCF7;
}
.chat-message {
    max-width: 75%;
    padding: 12px 15px;
    border-radius: 15px;
    font-size: 13px;
    line-height: 1.6;
    overflow-wrap: anywhere;
}
.chat-message.mine {
    align-self: flex-end;
    background: #5D7B3D;
    color: white;
    border-bottom-right-radius: 4px;
}
.chat-message.theirs {
    align-self: flex-start;
    background: #EAF1F6;
    color: #293321;
    border-bottom-left-radius: 4px;
}
.chat-message small {
    display: block;
    margin-top: 5px;
    font-size: 9px;
    opacity: .75;
    text-align: right;
}
.chat-room-form {
    display: flex;
    gap: 10px;
    padding: 16px;
    border-top: 1px solid #EEE9DE;
    background: white;
}
.chat-room-form textarea {
    flex: 1;
    min-height: 45px;
    max-height: 110px;
    resize: vertical;
    border: 1px solid #EEE9DE;
    border-radius: 12px;
    padding: 12px;
    font-family: inherit;
    font-size: 13px;
    outline: none;
}
.chat-room-form textarea:focus {
    border-color: #5D7B3D;
}
.chat-send {
    border: none;
    border-radius: 12px;
    padding: 0 20px;
    background: #E4568D;
    color: white;
    font-weight: 700;
    cursor: pointer;
}
.chat-send:hover {
    background: #d7477e;
}
.chat-back {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    margin-bottom: 15px;
    color: #5D7B3D;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
}
.chat-error {
    color: #d7477e;
    font-size: 12px;
    padding: 0 16px 10px;
}
@media(max-width:600px) {
    .chat-message { max-width: 90%; }
    .chat-room-messages { padding: 15px; }
    .chat-send { padding: 0 14px; }
}
</style>

@php
    $isSeller = auth()->id() == $conversation->seller_id;
    $otherUser = $isSeller ? $conversation->customer : $conversation->seller;
    $displayName = $isSeller
        ? ($otherUser->name ?? 'Pelanggan')
        : ($otherUser->store_name ?? $otherUser->name ?? 'Toko');
@endphp

<a href="{{ $isSeller ? route('seller.chats.index') : route('chat.index') }}" class="chat-back">
    <i class="fa-solid fa-arrow-left"></i> Kembali ke daftar chat
</a>

<div class="chat-room">
    <div class="chat-room-header">
        <div class="chat-room-avatar">
            {{ strtoupper(substr($displayName, 0, 1)) }}
        </div>
        <div>
            <h3>{{ $displayName }}</h3>
            <p>{{ $isSeller ? 'Pelanggan Downstairs' : 'Toko Downstairs' }}</p>
        </div>
    </div>

    <div class="chat-room-messages" id="chatMessages">
        @forelse($conversation->messages as $message)
            <div class="chat-message {{ $message->sender_id == auth()->id() ? 'mine' : 'theirs' }}">
                {{ $message->body }}
                <small>{{ $message->created_at->format('d/m/Y H:i') }}</small>
            </div>
        @empty
            <p style="text-align:center;color:#85877D;font-size:13px;margin:auto;">
                Belum ada pesan. Mulai percakapan sekarang!
            </p>
        @endforelse
    </div>

    @if($errors->any())
        <div class="chat-error">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('chat.send', $conversation->id) }}" method="POST" class="chat-room-form">
        @csrf
        <textarea name="body" placeholder="Tulis pesan..." maxlength="2000" required></textarea>
        <button type="submit" class="chat-send">
            <i class="fa-solid fa-paper-plane"></i>
        </button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const messages = document.getElementById('chatMessages');
    if (messages) messages.scrollTop = messages.scrollHeight;
});
</script>
@endsection