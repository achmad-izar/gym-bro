<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>GYMBRO - Gymbro AI Coach</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans bg-dark-bg text-white min-h-screen flex items-center justify-center p-2 md:p-6">
    <div class="w-full max-w-[1400px] bg-dark-card border border-dark-border rounded-xl shadow-2xl overflow-hidden">
        <div class="bg-dark-inner border-b border-dark-border px-4 py-3 flex items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <span class="w-3 h-3 bg-[#FF5F56] rounded-full"></span>
                <span class="w-3 h-3 bg-[#FFBD2E] rounded-full"></span>
                <span class="w-3 h-3 bg-[#27C93F] rounded-full"></span>
            </div>
            <div class="w-full max-w-xs bg-dark-bg border border-dark-border rounded-md px-4 py-1 text-center text-[11px] text-gray-500">
                {{ request()->getHost() }}{{ request()->getRequestUri() }}
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-[11px] bg-[#FF5F56]/20 text-[#FF5F56] border border-[#FF5F56]/40 px-3 py-1 rounded font-bold uppercase">Keluar</button>
            </form>
        </div>

        <div class="bg-dark-inner border-b border-dark-border px-6 py-3.5 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-8">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 bg-lime-accent rounded-lg flex items-center justify-center font-black text-black">G</div>
                    <span class="text-base font-black tracking-wider">GYMBRO</span>
                </div>
                <nav class="hidden md:flex items-center gap-2 text-xs">
                    <a href="{{ route('dashboard') }}" class="text-gray-400 hover:text-white px-4 py-2 rounded-lg">Dashboard</a>
                    <a href="{{ route('status.antrean') }}" class="text-gray-400 hover:text-white px-4 py-2 rounded-lg">Status Antrean</a>
                    <a href="{{ route('member.profile') }}" class="text-gray-400 hover:text-white px-4 py-2 rounded-lg">Profil Saya</a>
                    <a href="{{ route('member.ai') }}" class="bg-dark-bg text-lime-accent font-bold px-4 py-2 rounded-lg border border-dark-border">
                        Gymbro AI <span class="ml-1 rounded bg-lime-accent/15 px-1.5 py-0.5 text-[9px] font-black text-lime-accent">AI</span>
                    </a>
                </nav>
            </div>
            <div class="flex items-center gap-3">
                <span class="hidden sm:inline-flex items-center bg-dark-bg border border-dark-border text-lime-accent text-[10px] font-extrabold px-3 py-1.5 rounded-full uppercase">
                    {{ $user->membership_type }}
                </span>
                <div class="w-8 h-8 bg-dark-bg border border-dark-border rounded-full flex items-center justify-center text-lime-accent text-xs font-bold">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <div class="text-xs">
                    <p class="font-bold leading-tight">{{ $user->name }}</p>
                    <p class="text-[10px] text-gray-500">ID: {{ $user->member_id }}</p>
                </div>
            </div>
            <nav class="grid grid-cols-2 sm:grid-cols-4 gap-2 w-full text-center text-xs md:hidden">
                <a href="{{ route('dashboard') }}" class="bg-dark-card border border-dark-border text-gray-300 px-2 py-2 rounded-lg">Dashboard</a>
                <a href="{{ route('status.antrean') }}" class="bg-dark-card border border-dark-border text-gray-300 px-2 py-2 rounded-lg">Status Antrean</a>
                <a href="{{ route('member.profile') }}" class="bg-dark-card border border-dark-border text-gray-300 px-2 py-2 rounded-lg">Profil Saya</a>
                <a href="{{ route('member.ai') }}" class="bg-dark-bg border border-dark-border text-lime-accent font-bold px-2 py-2 rounded-lg">
                    Gymbro AI <span class="ml-1 rounded bg-lime-accent/15 px-1 py-0.5 text-[9px] font-black text-lime-accent">AI</span>
                </a>
            </nav>
        </div>

        <main class="grid grid-cols-1 lg:grid-cols-[320px_minmax(0,1fr)] gap-5 p-4 md:p-6 bg-dark-card">
            <aside class="space-y-4">
                <section class="bg-dark-inner border border-dark-border rounded-xl p-5">
                    <div class="flex items-center gap-3">
                        <span class="w-3 h-3 rounded-full {{ $isGeminiConfigured ? 'bg-green-400 shadow-[0_0_12px_rgba(74,222,128,0.65)]' : 'bg-amber-400' }}"></span>
                        <div>
                            <h1 class="text-sm font-black">{{ $isGeminiConfigured ? 'Gymbro AI Online' : 'Gymbro AI belum tersambung' }}</h1>
                            <p class="text-[10px] text-gray-400 mt-1">{{ $isGeminiConfigured ? 'Siap menemani sesi latihan Anda.' : 'Layanan AI perlu dikonfigurasi oleh admin.' }}</p>
                        </div>
                    </div>
                    <div class="mt-4 rounded-lg border border-dark-border bg-dark-card px-3 py-2.5">
                        <p class="text-[10px] text-gray-500">Profil yang dibaca AI</p>
                        <p class="text-xs font-bold text-lime-accent mt-1">{{ $user->name }}</p>
                    </div>
                </section>

                <section class="bg-dark-inner border border-dark-border rounded-xl p-5">
                    <h2 class="text-[10px] font-extrabold uppercase tracking-wider text-gray-400">Konteks latihan Anda</h2>
                    <dl class="space-y-3 mt-4">
                        <div class="flex items-start justify-between gap-3 text-xs">
                            <dt class="text-gray-500">Fokus</dt>
                            <dd class="font-semibold text-right">{{ $user->training_focus ?: 'Belum diatur' }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3 text-xs">
                            <dt class="text-gray-500">Zona favorit</dt>
                            <dd class="font-semibold text-right">{{ $user->favorite_zone ?: 'Belum diatur' }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3 text-xs">
                            <dt class="text-gray-500">Membership</dt>
                            <dd class="font-semibold text-right">{{ $user->membership_type ?: 'Belum diatur' }}</dd>
                        </div>
                    </dl>
                </section>

                <section class="bg-dark-inner border border-dark-border rounded-xl p-5">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="text-[10px] font-extrabold uppercase tracking-wider text-gray-400">Alat di GYMBRO</h2>
                        <span class="text-[10px] text-gray-500">{{ $equipment->count() }} aktif</span>
                    </div>
                    <div class="space-y-2 mt-3">
                        @forelse ($equipment as $item)
                            <div class="flex items-center justify-between gap-3 text-[11px]">
                                <span class="text-gray-300">{{ $item->name }} <span class="text-gray-600">· {{ $item->gymZone?->name }}</span></span>
                                <span class="shrink-0 text-gray-500">{{ $item->active_queue_count }}/{{ $item->queue_limit }}</span>
                            </div>
                        @empty
                            <p class="text-[11px] text-gray-500">Belum ada alat aktif terdaftar.</p>
                        @endforelse
                    </div>
                </section>

                <section class="bg-dark-inner border border-dark-border rounded-xl p-5">
                    <h2 class="text-[10px] font-extrabold uppercase tracking-wider text-gray-400">Mulai dengan cepat</h2>
                    <div class="flex flex-col gap-2 mt-3">
                        <button type="button" data-prompt="Cara pakai Bench Press yang benar" class="text-left bg-dark-card border border-dark-border hover:border-lime-accent/50 text-gray-300 px-3 py-2.5 rounded-lg text-[11px] transition">Cara pakai Bench Press yang benar</button>
                        <button type="button" data-prompt="Buatkan program latihan sesuai fokus latihan saya" class="text-left bg-dark-card border border-dark-border hover:border-lime-accent/50 text-gray-300 px-3 py-2.5 rounded-lg text-[11px] transition">Program latihan sesuai fokus saya</button>
                        <button type="button" data-prompt="Rekomendasikan alat yang antreannya paling sepi saat ini" class="text-left bg-dark-card border border-dark-border hover:border-lime-accent/50 text-gray-300 px-3 py-2.5 rounded-lg text-[11px] transition">Rekomendasi alat yang sepi</button>
                    </div>
                </section>
            </aside>

            <section class="bg-dark-inner border border-dark-border rounded-xl min-w-0 flex flex-col overflow-hidden">
                <div class="flex items-center justify-between gap-3 border-b border-dark-border px-4 md:px-5 py-4">
                    <div>
                        <h2 class="text-sm font-black">Ruang Obrolan</h2>
                        <p class="text-[10px] text-gray-500 mt-1">Tanyakan latihan, teknik alat, pemulihan, atau nutrisi kebugaran.</p>
                    </div>
                    <span class="hidden sm:inline-flex items-center gap-2 text-[10px] text-gray-400">
                        <span class="w-2 h-2 rounded-full {{ $isGeminiConfigured ? 'bg-green-400' : 'bg-amber-400' }}"></span>
                        {{ $isGeminiConfigured ? 'Online' : 'Belum dikonfigurasi' }}
                    </span>
                </div>

                <div id="chat-history" role="log" aria-live="polite" aria-label="Riwayat obrolan" class="flex-1 min-h-[360px] max-h-[68vh] overflow-y-auto p-4 md:p-5 space-y-4">
                    <div class="flex justify-start">
                        <div class="max-w-[90%] bg-dark-inner border border-dark-border rounded-2xl rounded-tl-md px-4 py-3 text-xs text-gray-200">
                            <p class="text-[10px] text-lime-accent font-bold mb-2">GYMBRO AI COACH</p>
                            <p>Hai, {{ $user->name }}! Saya siap bantu menyusun latihan yang sesuai dengan fokus dan fasilitas gym yang tersedia. Mau mulai dari mana?</p>
                        </div>
                    </div>
                </div>

                <div id="thinking-indicator" class="hidden items-center gap-2 px-5 pb-3 text-[11px] text-gray-400" role="status">
                    <span class="w-2 h-2 rounded-full bg-lime-accent animate-pulse"></span>
                    Gymbro AI sedang berpikir...
                </div>
                <form id="chat-form" data-endpoint="{{ route('member.ai.ask') }}" class="border-t border-dark-border p-3 md:p-4">
                    <div class="flex items-end gap-2">
                        <label for="message" class="sr-only">Pesan untuk Gymbro AI</label>
                        <textarea id="message" name="message" rows="1" maxlength="2000" required placeholder="Tulis pertanyaan latihan Anda..." class="min-h-[44px] max-h-32 flex-1 resize-y bg-dark-bg border border-dark-border focus:border-lime-accent rounded-xl px-4 py-3 text-xs text-white placeholder:text-gray-600 focus:outline-none"></textarea>
                        <button id="send-button" type="submit" class="shrink-0 inline-flex items-center gap-2 bg-lime-accent text-black font-black px-4 py-3 rounded-xl text-xs disabled:opacity-40 disabled:cursor-not-allowed transition" aria-label="Kirim pesan">
                            <span>Kirim</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 12h14m-7-7 7 7-7 7"></path>
                            </svg>
                        </button>
                    </div>
                    <div class="flex items-center justify-between gap-3 mt-2 px-1">
                        <p class="text-[10px] text-gray-600">Saran AI bukan pengganti konsultasi tenaga kesehatan.</p>
                        <p id="character-count" class="shrink-0 text-[10px] text-gray-600">0/2000</p>
                    </div>
                </form>
            </section>
        </main>
    </div>

    <script>
        const chatForm = document.getElementById('chat-form');
        const chatHistory = document.getElementById('chat-history');
        const messageInput = document.getElementById('message');
        const sendButton = document.getElementById('send-button');
        const thinkingIndicator = document.getElementById('thinking-indicator');
        const characterCount = document.getElementById('character-count');
        const conversation = [];
        let isSending = false;

        function appendInlineFormatting(container, text) {
            text.split(/(\*\*[^*]+\*\*)/g).forEach((part) => {
                if (part.startsWith('**') && part.endsWith('**')) {
                    const strong = document.createElement('strong');
                    strong.textContent = part.slice(2, -2);
                    container.appendChild(strong);
                } else {
                    container.appendChild(document.createTextNode(part));
                }
            });
        }

        function appendAssistantFormatting(container, text) {
            let list = null;

            text.split(/\r?\n/).forEach((line) => {
                const listItem = line.match(/^\s*(?:[-*]\s+|\d+[.)]\s+)(.+)$/);

                if (listItem) {
                    if (!list) {
                        list = document.createElement('ul');
                        list.className = 'list-disc pl-4 space-y-1';
                        container.appendChild(list);
                    }

                    const item = document.createElement('li');
                    appendInlineFormatting(item, listItem[1]);
                    list.appendChild(item);
                    return;
                }

                list = null;

                if (line.trim() === '') {
                    return;
                }

                const paragraph = document.createElement('p');
                paragraph.className = 'whitespace-pre-wrap';
                appendInlineFormatting(paragraph, line);
                container.appendChild(paragraph);
            });
        }

        function appendMessage(role, text) {
            const row = document.createElement('div');
            row.className = role === 'user' ? 'flex justify-end' : 'flex justify-start';

            const bubble = document.createElement('div');
            bubble.className = role === 'user'
                ? 'max-w-[90%] bg-lime-accent text-black rounded-2xl rounded-tr-md px-4 py-3 text-xs'
                : 'max-w-[90%] bg-dark-inner border border-dark-border text-gray-200 rounded-2xl rounded-tl-md px-4 py-3 text-xs space-y-2';

            if (role === 'model') {
                const label = document.createElement('p');
                label.className = 'text-[10px] text-lime-accent font-bold';
                label.textContent = 'GYMBRO AI COACH';
                bubble.appendChild(label);
                appendAssistantFormatting(bubble, text);
            } else {
                bubble.textContent = text;
            }

            row.appendChild(bubble);
            chatHistory.appendChild(row);
            chatHistory.scrollTop = chatHistory.scrollHeight;
        }

        function setSendingState(sending) {
            isSending = sending;
            sendButton.disabled = sending;
            messageInput.disabled = sending;
            document.querySelectorAll('[data-prompt]').forEach((button) => {
                button.disabled = sending;
            });
            thinkingIndicator.classList.toggle('hidden', !sending);
            thinkingIndicator.classList.toggle('flex', sending);
        }

        async function sendMessage(message) {
            const trimmedMessage = message.trim();

            if (isSending || trimmedMessage === '') {
                return;
            }

            appendMessage('user', trimmedMessage);
            conversation.push({ role: 'user', text: trimmedMessage });
            setSendingState(true);

            try {
                const response = await fetch(chatForm.dataset.endpoint, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        message: trimmedMessage,
                        history: conversation.slice(0, -1).slice(-10),
                    }),
                });

                let result;

                try {
                    result = await response.json();
                } catch {
                    throw new Error('Respons Gymbro AI tidak dapat dibaca. Silakan coba lagi.');
                }

                if (!response.ok) {
                    throw new Error(typeof result.message === 'string'
                        ? result.message
                        : 'Gymbro AI belum bisa menjawab. Silakan coba lagi.');
                }

                if (typeof result.message !== 'string' || result.message.trim() === '') {
                    throw new Error('Gymbro AI belum memberikan jawaban. Silakan coba lagi.');
                }

                conversation.push({ role: 'model', text: result.message });
                appendMessage('model', result.message);
                messageInput.value = '';
                characterCount.textContent = '0/2000';
            } catch (error) {
                conversation.pop();
                const feedback = error instanceof Error && error.name === 'Error'
                    ? error.message
                    : 'Koneksi ke Gymbro AI terputus. Periksa jaringan Anda lalu coba lagi.';
                appendMessage('model', feedback);
            } finally {
                setSendingState(false);
                messageInput.focus();
            }
        }

        chatForm.addEventListener('submit', (event) => {
            event.preventDefault();
            sendMessage(messageInput.value);
        });

        messageInput.addEventListener('input', () => {
            characterCount.textContent = `${messageInput.value.length}/2000`;
        });

        document.querySelectorAll('[data-prompt]').forEach((button) => {
            button.addEventListener('click', () => {
                sendMessage(button.dataset.prompt);
            });
        });
    </script>
</body>
</html>
