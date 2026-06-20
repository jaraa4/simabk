<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ruang Chat Konseling') }}
        </h2>
    </x-slot>

    <div class="min-h-screen bg-gradient-to-br from-violet-50 via-purple-50 to-fuchsia-50 relative overflow-hidden">

        {{-- Subtle Background Blobs --}}
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <div class="absolute -top-32 -right-32 w-80 h-80 bg-violet-400/15 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-32 -left-32 w-80 h-80 bg-purple-400/15 rounded-full blur-3xl"></div>
        </div>

        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-6 relative z-10">

            {{-- Chat Card --}}
            <div class="bg-white/80 backdrop-blur-xl rounded-[2rem] shadow-2xl border border-white/60 overflow-hidden flex flex-col" style="min-height: 80vh;">

                {{-- ===== CHAT HEADER ===== --}}
                <div class="bg-gradient-to-r from-violet-700 via-purple-700 to-indigo-700 px-6 py-5 relative overflow-hidden flex-shrink-0">
                    {{-- Decorative --}}
                    <div class="absolute top-0 right-0 w-48 h-48 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/4 blur-xl"></div>
                    <div class="absolute bottom-0 left-1/3 w-32 h-32 bg-fuchsia-500/10 rounded-full translate-y-1/2 blur-lg"></div>

                    <div class="relative z-10 flex items-start justify-between gap-4">
                        <div class="flex items-center gap-4 flex-1 min-w-0">
                            {{-- Avatar --}}
                            <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-comments text-white text-xl"></i>
                            </div>
                            <div class="min-w-0">
                                <h2 class="text-lg font-bold text-white truncate">{{ $session->subject }}</h2>
                                <div class="flex flex-wrap items-center gap-2 mt-1">
                                    {{-- Other Party Name --}}
                                    <span class="text-violet-200 text-sm flex items-center gap-1.5">
                                        <i class="fa-solid fa-user"></i>
                                        @auth
                                            @if(auth()->user()->role === 'guru')
                                                {{-- Guru sees siswa; hide if anonymous --}}
                                                @if($session->is_anonymous)
                                                    <span class="font-semibold text-fuchsia-200">🎭 Anonim</span>
                                                @else
                                                    {{ $session->siswa->name ?? 'Siswa' }}
                                                @endif
                                            @else
                                                {{-- Siswa sees guru --}}
                                                {{ $session->guru->name ?? 'Guru BK' }}
                                            @endif
                                        @endauth
                                    </span>

                                    {{-- Status Badge --}}
                                    @php
                                        $statusConfig = [
                                            'pending'   => ['bg-yellow-400/20 text-yellow-200 border-yellow-300/30', 'fa-clock', 'Menunggu'],
                                            'approved'  => ['bg-green-400/20 text-green-200 border-green-300/30', 'fa-circle-check', 'Aktif'],
                                            'completed' => ['bg-white/10 text-white/70 border-white/20', 'fa-flag-checkered', 'Selesai'],
                                            'rejected'  => ['bg-red-400/20 text-red-200 border-red-300/30', 'fa-ban', 'Ditolak'],
                                        ];
                                        $sc = $statusConfig[$session->status] ?? ['bg-white/10 text-white/70 border-white/20', 'fa-question', $session->status];
                                    @endphp
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $sc[0] }}">
                                        <i class="fa-solid {{ $sc[1] }}"></i>
                                        {{ $sc[2] }}
                                    </span>

                                    @if($session->is_anonymous)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-400/20 text-indigo-200 border border-indigo-300/30">
                                            🎭 Anonim
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Back Button --}}
                        <div class="flex-shrink-0">
                            @auth
                                @if(auth()->user()->role === 'guru')
                                    <a href="{{ route('guru.counseling.index') }}"
                                        class="flex items-center gap-1.5 bg-white/15 hover:bg-white/25 text-white text-sm font-medium px-4 py-2 rounded-xl border border-white/20 transition-all">
                                        <i class="fa-solid fa-arrow-left"></i>
                                        Kembali
                                    </a>
                                @else
                                    <a href="{{ route('siswa.counseling.index') }}"
                                        class="flex items-center gap-1.5 bg-white/15 hover:bg-white/25 text-white text-sm font-medium px-4 py-2 rounded-xl border border-white/20 transition-all">
                                        <i class="fa-solid fa-arrow-left"></i>
                                        Kembali
                                    </a>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>

                {{-- ===== SESSION CLOSED NOTICE ===== --}}
                @if(in_array($session->status, ['completed', 'rejected']))
                    <div class="flex-shrink-0 mx-4 mt-4 flex items-center gap-3 bg-amber-50 border border-amber-200 text-amber-800 rounded-2xl px-5 py-3">
                        <i class="fa-solid fa-lock text-amber-500"></i>
                        <span class="text-sm font-medium">Sesi konseling telah ditutup. Tidak dapat mengirim pesan baru.</span>
                    </div>
                @endif

                {{-- ===== MESSAGES AREA ===== --}}
                <div id="chatMessages"
                    class="flex-1 overflow-y-auto px-5 py-5 space-y-4"
                    style="max-height: 55vh; min-height: 300px;">

                    @if($session->messages->isEmpty())
                        <div class="flex flex-col items-center justify-center h-full py-12 text-center">
                            <div class="w-20 h-20 bg-violet-100 rounded-full flex items-center justify-center mb-4">
                                <i class="fa-solid fa-comments text-violet-300 text-3xl"></i>
                            </div>
                            <p class="text-gray-400 text-sm font-medium">Belum ada pesan. Mulai percakapanmu!</p>
                        </div>
                    @else
                        @foreach($session->messages as $msg)
                            @php
                                $isMine = auth()->id() === $msg->sender_id;

                                // Determine display name
                                $isAnon = ($session->is_anonymous && $msg->sender_id === $session->siswa_id && auth()->user()->role === 'guru');
                                
                                if ($isAnon) {
                                    $senderName = '🎭 Anonim';
                                } else {
                                    $senderName = $msg->sender->name ?? 'Pengguna';
                                }

                                // Determine Foto Profil
                                $fotoProfil = null;
                                if (!$isAnon && $msg->sender) {
                                    if ($msg->sender->role === 'siswa' && $msg->sender->wargaBelajar) {
                                        $fotoProfil = $msg->sender->wargaBelajar->foto_profil;
                                    } else {
                                        $fotoProfil = $msg->sender->foto_profil;
                                    }
                                }
                            @endphp

                            <div class="flex {{ $isMine ? 'justify-end' : 'justify-start' }} gap-2">
                                {{-- Avatar for received --}}
                                @if(!$isMine)
                                    <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-indigo-400 to-violet-500 flex items-center justify-center flex-shrink-0 self-end shadow-sm overflow-hidden">
                                        @if($fotoProfil)
                                            <img src="{{ asset($fotoProfil) }}" alt="Foto" class="w-full h-full object-cover">
                                        @else
                                            <i class="fa-solid {{ $isAnon ? 'fa-user-secret' : 'fa-user' }} text-white text-xs"></i>
                                        @endif
                                    </div>
                                @endif

                                <div class="{{ $isMine ? 'items-end' : 'items-start' }} flex flex-col gap-1 max-w-[75%]">
                                    {{-- Sender name --}}
                                    <span class="text-xs text-gray-400 px-1 {{ $isMine ? 'text-right' : 'text-left' }}">
                                        {{ $isMine ? 'Kamu' : $senderName }}
                                    </span>

                                    {{-- Bubble --}}
                                    @if($isMine)
                                        <div class="bg-gradient-to-br from-violet-600 to-purple-600 text-white px-4 py-3 rounded-2xl rounded-br-none shadow-md shadow-violet-200/50">
                                            <p class="text-sm leading-relaxed break-words">{{ $msg->message }}</p>
                                        </div>
                                    @else
                                        <div class="bg-white/80 backdrop-blur-sm text-gray-800 px-4 py-3 rounded-2xl rounded-bl-none shadow-md border border-white/60">
                                            <p class="text-sm leading-relaxed break-words">{{ $msg->message }}</p>
                                        </div>
                                    @endif

                                    {{-- Timestamp --}}
                                    <span class="text-xs text-gray-400 px-1">
                                        {{ $msg->created_at->format('H:i') }}
                                        &bull; {{ $msg->created_at->translatedFormat('d M') }}
                                    </span>
                                </div>

                                {{-- Avatar for sent --}}
                                @if($isMine)
                                    <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-violet-600 to-purple-600 flex items-center justify-center flex-shrink-0 self-end shadow-sm overflow-hidden">
                                        @if($fotoProfil)
                                            <img src="{{ asset($fotoProfil) }}" alt="Foto" class="w-full h-full object-cover">
                                        @else
                                            <i class="fa-solid fa-user text-white text-xs"></i>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    @endif

                    {{-- Anchor for auto-scroll --}}
                    <div id="chatBottom"></div>
                </div>

                {{-- ===== MESSAGE INPUT FORM ===== --}}
                @if(!in_array($session->status, ['completed', 'rejected']))
                    <div class="flex-shrink-0 border-t border-white/40 bg-white/60 backdrop-blur-sm px-5 py-4">
                        @auth
                            @php
                                $messageRoute = auth()->user()->role === 'guru'
                                    ? route('guru.counseling.message', $session->id)
                                    : route('siswa.counseling.message', $session->id);
                            @endphp
                        @endauth
                        <form action="{{ $messageRoute }}" method="POST" class="flex items-center gap-3">
                            @csrf
                            <div class="flex-1 relative">
                                <input type="text"
                                    name="message"
                                    id="messageInput"
                                    required
                                    autocomplete="off"
                                    placeholder="Ketik pesanmu di sini..."
                                    class="w-full bg-white/90 border border-white/60 rounded-2xl px-5 py-3 text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-violet-400 focus:border-transparent shadow-sm text-sm transition-all">
                            </div>
                            <button type="submit"
                                class="flex-shrink-0 flex items-center gap-2 bg-gradient-to-r from-violet-600 to-purple-600 hover:from-violet-700 hover:to-purple-700 text-white font-semibold px-5 py-3 rounded-2xl transition-all duration-200 hover:scale-105 shadow-lg shadow-violet-200 text-sm">
                                <i class="fa-solid fa-paper-plane"></i>
                                <span class="hidden sm:inline">Kirim</span>
                            </button>
                        </form>
                    </div>
                @else
                    <div class="flex-shrink-0 border-t border-white/40 bg-gray-50/60 backdrop-blur-sm px-5 py-4 text-center">
                        <p class="text-sm text-gray-400 flex items-center justify-center gap-2">
                            <i class="fa-solid fa-lock text-gray-300"></i>
                            Sesi konseling telah ditutup. Tidak dapat mengirim pesan baru.
                        </p>
                    </div>
                @endif

            </div>
        </div>
    </div>

    {{-- ===== JAVASCRIPT ===== --}}
    <script>
        // Auto-scroll to bottom of chat on page load
        function scrollToBottom() {
            const chatEl = document.getElementById('chatMessages');
            if (chatEl) {
                chatEl.scrollTop = chatEl.scrollHeight;
            }
        }

        // Scroll on load
        document.addEventListener('DOMContentLoaded', function () {
            scrollToBottom();
        });

        // Auto-refresh every 10 seconds to get new messages
        @if(!in_array($session->status, ['completed', 'rejected']))
        setInterval(function () {
            // Preserve scroll position before reload only if user is near the bottom
            const chatEl = document.getElementById('chatMessages');
            const isNearBottom = chatEl
                ? (chatEl.scrollHeight - chatEl.scrollTop - chatEl.clientHeight) < 100
                : true;

            // Simple page reload for new messages
            window.location.reload();
        }, 10000);
        @endif

        // Focus message input on load
        const msgInput = document.getElementById('messageInput');
        if (msgInput) {
            msgInput.focus();
        }

        // Allow pressing Enter to submit the form
        if (msgInput) {
            msgInput.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    this.closest('form').submit();
                }
            });
        }
    </script>
</x-app-layout>
