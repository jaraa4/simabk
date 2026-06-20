<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('siswa.dashboard') }}" class="w-10 h-10 bg-white/80 backdrop-blur border border-gray-200 rounded-2xl flex items-center justify-center text-gray-500 hover:text-primary-dark hover:border-primary transition-all shadow-sm">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h2 class="font-extrabold text-2xl text-gray-800 leading-tight">
                {{ __('Mengerjakan Kuis') }}
            </h2>
        </div>
    </x-slot>

    <!-- Animated BG -->
    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-[32rem] h-[32rem] bg-orange-400/10 rounded-full blur-3xl animate-blob"></div>
        <div class="absolute top-1/2 -left-40 w-80 h-80 bg-primary/10 rounded-full blur-3xl animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-20 right-1/3 w-72 h-72 bg-yellow-300/10 rounded-full blur-3xl animate-blob animation-delay-4000"></div>
    </div>

    <div class="py-12 min-h-screen relative z-10" id="quizContainer">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Quiz Header Sticky -->
            <div class="sticky top-4 z-30">
                <div class="bg-white/90 backdrop-blur-xl rounded-[2rem] p-6 shadow-2xl border border-white/80 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                    <div class="flex-1">
                        <span class="bg-gradient-to-r from-orange-100 to-yellow-100 text-orange-700 border border-orange-200 font-extrabold px-4 py-1.5 rounded-full text-[10px] uppercase tracking-widest mb-3 inline-block shadow-sm">
                            <i class="fas fa-star mr-1"></i> Kuis Akademik
                        </span>
                        <h1 class="text-3xl font-black text-gray-900 leading-tight">{{ $quiz->judul }}</h1>
                        @if($quiz->deskripsi)
                            <p class="text-gray-500 mt-1 font-medium">{{ $quiz->deskripsi }}</p>
                        @endif
                        <div class="flex items-center gap-3 mt-3">
                            <span class="text-xs font-bold text-gray-500 bg-gray-100 px-3 py-1 rounded-lg border border-gray-200 flex items-center gap-1.5">
                                <i class="fas fa-list text-gray-400"></i> {{ $quiz->questions->count() }} Soal
                            </span>
                            <span class="text-xs font-bold text-gray-500 bg-gray-100 px-3 py-1 rounded-lg border border-gray-200 flex items-center gap-1.5">
                                <i class="fas fa-chalkboard-teacher text-gray-400"></i> {{ $quiz->jadwalBelajar->nama_program }}
                            </span>
                        </div>
                    </div>
                    
                    <!-- Timer -->
                    <div id="timerBox" class="relative bg-gray-900 text-white px-8 py-5 rounded-3xl shadow-2xl flex flex-col items-center justify-center shrink-0 overflow-hidden min-w-[150px]">
                        <div class="absolute inset-0 bg-gradient-to-br from-orange-600/20 to-transparent"></div>
                        <span class="text-[10px] font-black uppercase tracking-[0.2em] opacity-60 mb-1 relative z-10">Sisa Waktu</span>
                        <div class="text-4xl font-black font-mono tracking-wider relative z-10" id="timerDisplay">--:--</div>
                        <!-- Progress ring placeholder -->
                        <div class="absolute bottom-0 left-0 right-0 h-1 bg-white/10 rounded-b-3xl">
                            <div id="timerBar" class="h-full bg-orange-400 rounded-b-3xl transition-all duration-1000" style="width: 100%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Progress indicator -->
            <div class="flex items-center gap-3 px-2">
                <span class="text-xs font-black text-gray-500 uppercase tracking-widest">Progress</span>
                <div class="flex-1 bg-gray-200 rounded-full h-2">
                    <div id="progressBar" class="bg-gradient-to-r from-orange-400 to-red-500 h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
                </div>
                <span id="progressText" class="text-xs font-black text-gray-500">0 / {{ $quiz->questions->count() }}</span>
            </div>

            <!-- Quiz Questions Form -->
            <form action="{{ route('siswa.quiz.submit', $quiz->id) }}" method="POST" id="quizForm" class="space-y-6">
                @csrf
                <input type="hidden" name="tab_switch_count" id="tab_switch_count_input" value="0">
                
                @forelse($quiz->questions as $index => $q)
                    <div class="quiz-card bg-white/90 backdrop-blur-xl rounded-[2rem] p-8 shadow-xl border border-white hover:shadow-2xl transition-all duration-300 relative overflow-hidden group" data-index="{{ $index }}">
                        <!-- Question number accent -->
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-orange-50 to-transparent rounded-bl-[5rem] pointer-events-none group-hover:from-orange-100 transition-colors duration-300"></div>
                        <span class="absolute top-6 right-7 text-4xl font-black text-gray-100 group-hover:text-orange-100 transition-colors">{{ $index + 1 }}</span>
                        
                        <div class="flex items-start gap-5 mb-8">
                            <div class="bg-gradient-to-br from-orange-500 to-red-500 text-white w-12 h-12 rounded-2xl flex items-center justify-center font-black text-lg shrink-0 shadow-lg shadow-orange-500/30">
                                {{ $index + 1 }}
                            </div>
                            <div class="flex-1">
                                @if($q->jenis_soal == 'esai')
                                    <span class="inline-block text-[10px] font-black uppercase tracking-widest bg-purple-100 text-purple-600 border border-purple-200 px-3 py-1 rounded-full mb-2">Esai</span>
                                @else
                                    <span class="inline-block text-[10px] font-black uppercase tracking-widest bg-blue-100 text-blue-600 border border-blue-200 px-3 py-1 rounded-full mb-2">Pilihan Ganda</span>
                                @endif
                                <h3 class="text-xl font-bold text-gray-800 leading-relaxed">{{ $q->pertanyaan }}</h3>
                            </div>
                        </div>

                        <div class="ml-17 pl-1">
                            @if($q->jenis_soal == 'ganda')
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    @foreach(['A' => $q->opsi_a, 'B' => $q->opsi_b, 'C' => $q->opsi_c, 'D' => $q->opsi_d] as $key => $opsi)
                                    @if($opsi)
                                    <label class="relative block cursor-pointer group/opt quiz-option" data-qid="{{ $q->id }}">
                                        <input type="radio" name="jawaban[{{ $q->id }}]" value="{{ $key }}" class="peer sr-only" onchange="onAnswerChange({{ $index }})">
                                        <div class="bg-gray-50 border-2 border-gray-200 rounded-2xl p-5 peer-checked:bg-gradient-to-r peer-checked:from-orange-50 peer-checked:to-yellow-50 peer-checked:border-orange-400 transition-all duration-200 group-hover/opt:bg-gray-100 group-hover/opt:border-gray-300 flex gap-4 items-center shadow-sm hover:shadow-md">
                                            <div class="w-10 h-10 rounded-xl bg-gray-200 peer-checked:bg-orange-400 flex items-center justify-center font-black text-gray-600 peer-checked:text-white shrink-0 transition-all duration-200 group-hover/opt:bg-gray-300">
                                                {{ $key }}
                                            </div>
                                            <span class="text-gray-700 font-semibold leading-snug">{{ $opsi }}</span>
                                        </div>
                                        <div class="absolute right-5 top-1/2 -translate-y-1/2 opacity-0 peer-checked:opacity-100 text-orange-500 transition-all duration-200 transform peer-checked:scale-100 scale-75">
                                            <i class="fas fa-check-circle text-2xl"></i>
                                        </div>
                                    </label>
                                    @endif
                                    @endforeach
                                </div>
                            @else
                                <div class="w-full">
                                    <label class="block text-sm font-extrabold text-gray-600 mb-3 uppercase tracking-widest">Jawaban Esai Anda</label>
                                    <textarea name="jawaban[{{ $q->id }}]" rows="6" 
                                        placeholder="Tulis jawaban Anda secara lengkap dan jelas di sini..." 
                                        class="w-full rounded-2xl border-2 border-gray-200 focus:border-orange-400 focus:ring focus:ring-orange-400/20 bg-gray-50 focus:bg-white transition-all duration-300 p-5 font-medium text-gray-800 resize-none shadow-inner"
                                        onkeyup="onEssayChange({{ $index }})"></textarea>
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="bg-white/80 backdrop-blur-xl rounded-[2rem] p-16 text-center border border-white shadow-xl">
                        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-box-open text-4xl text-gray-300"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-700 mb-2">Kuis Belum Siap</h3>
                        <p class="text-gray-500 font-medium">Kuis ini belum memiliki soal. Hubungi guru Anda.</p>
                    </div>
                @endforelse

                @if($quiz->questions->count() > 0)
                    <div class="pt-4 pb-8">
                        <div class="bg-white/90 backdrop-blur-xl rounded-[2rem] p-6 shadow-xl border border-white flex flex-col sm:flex-row items-center justify-between gap-4">
                            <div class="text-center sm:text-left">
                                <p class="text-sm font-bold text-gray-600">Pastikan semua soal telah dijawab sebelum mengumpulkan.</p>
                                <p id="answeredCount" class="text-xs text-gray-400 mt-1 font-medium">0 dari {{ $quiz->questions->count() }} soal telah dijawab</p>
                            </div>
                            <button type="submit" id="btnSubmit" 
                                class="w-full sm:w-auto bg-gradient-to-r from-gray-900 to-gray-800 hover:from-black hover:to-gray-900 text-white font-black py-4 px-10 rounded-2xl shadow-2xl transition-all duration-300 transform hover:-translate-y-1 flex items-center justify-center gap-3 text-lg group relative overflow-hidden border border-gray-700">
                                <span class="absolute inset-0 w-0 bg-white/10 group-hover:w-full transition-all duration-500 rounded-2xl"></span>
                                <span class="relative z-10 flex items-center gap-3">
                                    Kumpulkan Jawaban
                                    <i class="fas fa-paper-plane group-hover:translate-x-2 group-hover:-translate-y-1 transition-transform duration-300"></i>
                                </span>
                            </button>
                        </div>
                    </div>
                @endif
            </form>
        </div>
    </div>

    <style>
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob { animation: blob 10s infinite; }
        .animation-delay-2000 { animation-delay: 2s; }
        .animation-delay-4000 { animation-delay: 4s; }
        .ml-17 { margin-left: 4.25rem; }
    </style>

    @push('scripts')
    <script>
        const totalSoal = {{ $quiz->questions->count() }};
        const totalSeconds = {{ $quiz->waktu_menit }} * 60;
        let timeLeft = totalSoal > 0 ? totalSeconds : 0;
        let answered = {};
        
        const timerDisplay = document.getElementById('timerDisplay');
        const timerBox = document.getElementById('timerBox');
        const timerBar = document.getElementById('timerBar');
        const form = document.getElementById('quizForm');
        const btnSubmit = document.getElementById('btnSubmit');
        const progressBar = document.getElementById('progressBar');
        const progressText = document.getElementById('progressText');
        const answeredCount = document.getElementById('answeredCount');
        
        function updateTimer() {
            if (timeLeft <= 0) {
                clearInterval(timerInterval);
                timerDisplay.innerText = "00:00";
                timerBar.style.width = '0%';
                form.submit();
                return;
            }
            
            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;
            timerDisplay.innerText = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            
            // Update bar
            const pct = (timeLeft / totalSeconds) * 100;
            timerBar.style.width = pct + '%';
            
            // Warning color when < 1 minute
            if (timeLeft <= 60 && !timerBox.classList.contains('shake')) {
                timerBox.classList.remove('bg-gray-900');
                timerBox.classList.add('bg-red-600', 'animate-pulse');
                timerBar.classList.remove('bg-orange-400');
                timerBar.classList.add('bg-white');
            }
            
            timeLeft--;
        }
        
        const timerInterval = setInterval(updateTimer, 1000);
        updateTimer();

        function onAnswerChange(index) {
            answered[index] = true;
            updateProgress();
        }
        
        function onEssayChange(index) {
            const textarea = document.querySelector(`textarea[name^="jawaban"]:nth-of-type(${index + 1})`);
            answered[index] = true;
            updateProgress();
        }
        
        // Listen to all radio changes
        document.querySelectorAll('input[type="radio"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const name = this.name; // jawaban[id]
                const cardIndex = this.closest('.quiz-card').dataset.index;
                answered[cardIndex] = true;
                updateProgress();
            });
        });
        
        document.querySelectorAll('textarea').forEach((ta, idx) => {
            ta.addEventListener('input', function() {
                const cardIndex = this.closest('.quiz-card').dataset.index;
                if (this.value.trim()) {
                    answered[cardIndex] = true;
                } else {
                    delete answered[cardIndex];
                }
                updateProgress();
            });
        });
        
        function updateProgress() {
            const count = Object.keys(answered).length;
            const pct = (count / totalSoal) * 100;
            progressBar.style.width = pct + '%';
            progressText.innerText = `${count} / ${totalSoal}`;
            if (answeredCount) {
                answeredCount.innerText = `${count} dari ${totalSoal} soal telah dijawab`;
            }
        }

        form.addEventListener('submit', function(e) {
            btnSubmit.disabled = true;
            btnSubmit.innerHTML = '<span class="relative z-10 flex items-center gap-3"><i class="fas fa-spinner fa-spin text-xl"></i> Memproses Jawaban...</span>';
        });

        // Anti-Cheat: Prevent opening other tabs
        let cheatWarnings = 0;
        const maxWarnings = 2;
        let hasSubmitted = false;
        
        function handleCheat() {
            if (timeLeft <= 0 || hasSubmitted) return;
            cheatWarnings++;
            document.getElementById('tab_switch_count_input').value = cheatWarnings;
            
            if (cheatWarnings >= maxWarnings) {
                alert("Anda terdeteksi meninggalkan halaman kuis berulang kali. Kuis otomatis dikumpulkan!");
                hasSubmitted = true;
                form.submit();
            } else {
                alert(`PERINGATAN! Anda dilarang membuka tab atau aplikasi lain.\nPeringatan ke-${cheatWarnings} dari ${maxWarnings}.\nJika melanggar lagi, kuis otomatis dikumpulkan.`);
            }
        }

        document.addEventListener("visibilitychange", () => {
            if (document.hidden) {
                handleCheat();
            }
        });
        
        window.addEventListener("blur", () => {
            if (!document.hidden) {
                handleCheat();
            }
        });
    </script>
    @endpush
</x-app-layout>
