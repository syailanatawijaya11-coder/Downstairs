@extends($isSeller ? 'layouts.seller' : 'customer.layouts.account')

@section('title', 'Chat Toko | Downstairs')
@section('heading', 'Chat Toko')
@section('breadcrumb', 'Chat Toko')
@section('page-title', 'Chat Toko')

@section('content')
<style>
.chat-list-page {
    color: #293321;
}
.chat-list-header {
    background: #FFF9EF;
    border: 1px solid #EEE9DE;
    border-radius: 18px;
    padding: 22px;
    margin-bottom: 22px;
}
.chat-list-header h2 {
    font-size: 20px;
    margin-bottom: 6px;
}
.chat-list-header p {
    color: #85877D;
    font-size: 13px;
}
.chat-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.chat-card {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 17px;
    background: white;
    border: 1px solid #EEE9DE;
    border-radius: 16px;
    text-decoration: none;
    color: #293321;
    transition: .2s;
}
.chat-card:hover {
    border-color: #5D7B3D;
    transform: translateY(-2px);
}
.chat-avatar {
    width: 52px;
    height: 52px;
    border-radius: 15px;
    background: #A7C7E4;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    overflow: hidden;
    color: #293321;
    font-size: 20px;
    font-weight: 700;
}
.chat-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.chat-info {
    flex: 1;
    min-width: 0;
}
.chat-info h3 {
    font-size: 14px;
    font-weight: 700;
    margin-bottom: 5px;
}
.chat-info p {
    color: #85877D;
    font-size: 12px;
    overflow: hidden;
    white-space: nowrap;
    text-overflow: ellipsis;
}
.chat-arrow {
    color: #5D7B3D;
    font-size: 18px;
}
.chat-empty {
    background: white;
    border: 1px dashed #D9D4C8;
    border-radius: 18px;
    padding: 55px 20px;
    text-align: center;
}
.chat-empty-icon {
    width: 65px;
    height: 65px;
    border-radius: 20px;
    background: #F29BB9;
    display: grid;
    place-items: center;
    margin: 0 auto 16px;
    font-size: 25px;
}
.chat-empty h3 {
    font-size: 16px;
    margin-bottom: 7px;
}
.chat-empty p {
    color: #85877D;
    font-size: 13px;
}
@media(max-width:600px) {
    .chat-card { padding: 13px; }
}
</style>

<div class="chat-list-page">
    <div class="chat-list-header">
        <h2>{{ $isSeller ? 'Pesan dari Pelanggan' : 'Percakapan Saya' }}</h2>
        <p>
            {{ $isSeller
                ? 'Kelola percakapan dan layani pelanggan toko kamu.'
                : 'Hubungi toko favoritmu dan tanyakan informasi produk.' }}
        </p>
    </div>

    @if($conversations->count())
        <div class="chat-list">
            @foreach($conversations as $conversation)
                @php
                    $otherUser = $isSeller
                        ? $conversation->customer
                        : $conversation->seller;

                    $lastMessage = $conversation->messages->sortByDesc('created_at')->first();

                    $avatar = $isSeller
                        ? ($otherUser->photo ?? null)
                        : ($otherUser->store_logo ?? $otherUser->photo ?? null);

                    $displayName = $isSeller
                        ? ($otherUser->name ?? 'Pelanggan')
                        : ($otherUser->store_name ?? $otherUser->name ?? 'Toko');
                @endphp

                <a href="{{ route('chat.show', $conversation->id) }}" class="chat-card">
                    <div class="chat-avatar">
                        @if($avatar)
                            <img src="{{ asset('storage/' . $avatar) }}" alt="Foto profil">
                        @else
                            {{ strtoupper(substr($displayName, 0, 1)) }}
                        @endif
                    </div>

                    <div class="chat-info">
                        <h3>{{ $displayName }}</h3>
                        <p>
                            {{ $lastMessage
                                ? $lastMessage->body
                                : 'Belum ada pesan. Mulai percakapan sekarang.' }}
                        </p>
                    </div>

                    <div class="chat-arrow">
                        <i class="fa-solid fa-chevron-right"></i>
                    </div>
                </a>
            @endforeach
        </div>

        <div style="margin-top:20px;">
            {{ $conversations->links() }}
        </div>
    @else
        <div class="chat-empty">
            <div class="chat-empty-icon">
                <i class="fa-regular fa-comments"></i>
            </div>
            <h3>Belum Ada Percakapan</h3>
            <p>
                {{ $isSeller
                    ? 'Pesan dari pelanggan akan muncul di halaman ini.'
                    : 'Kamu belum memulai percakapan dengan toko mana pun.' }}
            </p>
        </div>
    @endif
</div>
@endsection