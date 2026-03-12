@php
    $unreadCount = auth()->user()->unreadNotifications()->count();
    $notifs = auth()->user()->unreadNotifications()->take(10)->get();
@endphp

<div class="relative">
    {{-- BUTTON NOTIF --}}
    <button type="button"
            class="relative p-2 rounded-xl hover:bg-slate-100 transition"
            onclick="document.getElementById('notifDropdown').classList.toggle('hidden')">
        {{-- ICON: ganti sesuai file icon kamu --}}
        <img src="{{ asset('images/notification.png') }}" alt="Notif" class="w-6 h-6">

        @if($unreadCount > 0)
            <span class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-red-600 text-white text-[11px] font-bold flex items-center justify-center">
                {{ $unreadCount }}
            </span>
        @endif
    </button>

    {{-- DROPDOWN --}}
    <div id="notifDropdown"
         class="hidden absolute right-0 mt-2 w-[360px] bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden z-50">
        <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between">
            <div class="font-bold text-slate-900">Notifikasi</div>

            <form method="POST" action="{{ route('admin.notifications.readAll') }}">
                @csrf
                <button type="submit"
                        class="text-sm font-semibold text-blue-600 hover:text-blue-700">
                    Tandai semua dibaca
                </button>
            </form>
        </div>

        <div class="max-h-[420px] overflow-y-auto">
            @forelse($notifs as $notif)
                @php
                    $title = $notif->data['title'] ?? 'Notifikasi';
                    $code  = $notif->data['code'] ?? '';
                    $name  = $notif->data['name'] ?? '';
                @endphp

                <a href="{{ route('admin.notifications.open', $notif->id) }}"
                   class="block px-4 py-3 hover:bg-slate-50 border-b border-slate-100">
                    <div class="font-semibold text-slate-900">
                        {{ $title }}: {{ $name }} @if($code) ({{ $code }}) @endif
                    </div>
                    <div class="text-xs text-slate-500 mt-1">
                        {{ $notif->created_at->diffForHumans() }}
                        <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-[11px] font-semibold">
                            baru
                        </span>
                    </div>
                </a>
            @empty
                <div class="px-4 py-6 text-center text-slate-500">
                    Tidak ada notifikasi baru.
                </div>
            @endforelse
        </div>
    </div>
</div>

{{-- CLOSE DROPDOWN KETIKA KLIK DI LUAR --}}
<script>
    window.addEventListener('click', function(e) {
        const dropdown = document.getElementById('notifDropdown');
        const button = e.target.closest('button');
        const insideDropdown = e.target.closest('#notifDropdown');

        // kalau klik di dalam dropdown / tombol, biarkan
        if (insideDropdown) return;

        // kalau klik di tombol notif, biarkan toggle jalan
        if (button && button.querySelector('img[alt="Notif"]')) return;

        // kalau klik di luar, tutup dropdown
        if (dropdown && !dropdown.classList.contains('hidden')) {
            dropdown.classList.add('hidden');
        }
    });
</script>
