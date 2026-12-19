@extends('layouts.app')

@section('title', 'Asisten Nirmala - Karsa Nirmala')

@section('content')
<div class="mx-auto flex min-h-[78vh] w-full max-w-4xl flex-col justify-between gap-5 pb-4 pt-2">

    {{-- Header --}}
    <div class="flex items-center gap-4 border-b border-[#424947] pb-4">
        <img
            src="{{ asset('images/chatbot-avatar-peri.png') }}"
            alt="Avatar Asisten Edukasi Peri Nirmala"
            width="52"
            height="52"
            class="h-13 w-13 rounded-2xl border border-[#8CFC6F]/40 bg-[#131B19] object-cover"
        >
        <div>
            <p class="type-mono-sm text-xs text-[#8CFC6F]">Konsultasi Pengelolaan Sampah</p>
            <h1 class="font-editorial text-2xl font-semibold text-[#EEF5F1] sm:text-3xl">
                Asisten Edukasi Peri Nirmala
            </h1>
        </div>
    </div>

    {{-- Message Stream + Initial Empty State --}}
    <div id="chatMessages" class="flex flex-1 flex-col gap-4 overflow-y-auto py-2" aria-live="polite">
        <div id="chatEmptyPrompt" class="kn-panel my-auto p-6 sm:p-8">
            <p class="type-mono-sm text-xs text-[#00E3FD]">Siap Membantu</p>
            <h2 class="font-editorial mt-2 text-2xl font-semibold text-[#EEF5F1]">
                Tanyakan cara memilah, mendaur ulang, atau mengelola limbah rumah tangga.
            </h2>
            <p class="mt-2 text-sm text-[#A5ADA9]">
                Pilih salah satu topik di bawah ini atau ketik pertanyaan Anda secara langsung pada kolom pesan.
            </p>

            <div class="mt-5 flex flex-wrap gap-2.5">
                <button type="button" data-quick-prompt="Bagaimana cara memilah botol plastik sebelum disetor ke Bank Sampah?" class="btn-ghost-neon !min-h-[42px] !px-3.5 !py-2 !text-xs text-left">
                    Cara menyiapkan setoran botol plastik
                </button>
                <button type="button" data-quick-prompt="Bagaimana cara mengolah sampah organik sisa makanan menjadi kompos tanpa bau?" class="btn-ghost-neon !min-h-[42px] !px-3.5 !py-2 !text-xs text-left">
                    Kompos organik tanpa bau
                </button>
                <button type="button" data-quick-prompt="Mengapa baterai bekas termasuk e-waste dan bagaimana cara membuangnya dengan aman?" class="btn-ghost-neon !min-h-[42px] !px-3.5 !py-2 !text-xs text-left">
                    Penanganan aman baterai bekas
                </button>
            </div>
        </div>
    </div>

    {{-- Composer --}}
    <div class="kn-feature-card !p-4">
        <label for="chatInput" class="mb-2 block text-xs font-medium text-[#A5ADA9]">
            Pertanyaan untuk Peri Nirmala
        </label>
        <div class="flex items-center gap-2.5">
            <input
                id="chatInput"
                type="text"
                placeholder="Ketik pertanyaan seputar pemilahan atau daur ulang sampah..."
                class="kn-input flex-1"
            >

            <button
                id="chatSendBtn"
                type="button"
                aria-label="Kirim pertanyaan"
                class="btn-pill-neon !min-h-[48px] shrink-0 !px-5 !py-2.5 !text-sm"
            >
                <span>Kirim</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M5 12h14" />
                    <path d="m13 5 7 7-7 7" />
                </svg>
            </button>
        </div>

        <p id="chatStatus" class="mt-2.5 text-xs text-[#A5ADA9]" role="status">
            Terhubung ke layanan asisten FastAPI.
        </p>
    </div>

</div>

<script>
const FASTAPI_URL = "{{ env('FASTAPI_URL', 'http://127.0.0.1:8001') }}".replace(/\/+$/g, '');
const CHAT_ENDPOINT = `${FASTAPI_URL}/chat`;

const chatMessages = document.getElementById('chatMessages');
const chatEmptyPrompt = document.getElementById('chatEmptyPrompt');
const chatInput = document.getElementById('chatInput');
const chatSendBtn = document.getElementById('chatSendBtn');
const chatStatus = document.getElementById('chatStatus');

function cleanChatText(value) {
    return String(value ?? '')
        .replace(/^\s*#{1,6}\s*/gm, '')
        .replace(/\*\*(.*?)\*\*/g, '$1')
        .replace(/__(.*?)__/g, '$1')
        .replace(/`([^`]*)`/g, '$1')
        .replace(/^\s*[-*+]\s+/gm, '')
        .replace(/^\s*[-_=~*#`]{3,}\s*$/gm, '')
        .replace(/\s*[-—]{3,}\s*/g, ' ')
        .replace(/[ \t]{2,}/g, ' ')
        .replace(/\n{3,}/g, '\n\n')
        .trim();
}

function addChatBubble(text, sender) {
    if (chatEmptyPrompt) {
        chatEmptyPrompt.classList.add('hidden');
    }

    const wrapper = document.createElement('div');
    wrapper.className = sender === 'user' ? 'flex items-end justify-end' : 'flex items-start gap-3';

    const avatar = document.createElement('div');
    avatar.className = sender === 'user'
        ? 'hidden'
        : 'mt-1 flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-full border border-[#8CFC6F]/45 bg-[#131B19]';

    if (sender !== 'user') {
        avatar.innerHTML = '<img src="{{ asset('images/chatbot-avatar-peri.png') }}" alt="Avatar Peri Nirmala" width="36" height="36" class="h-full w-full rounded-full object-cover">';
    }

    const bubble = document.createElement('div');
    bubble.className = sender === 'user'
        ? 'max-w-[30rem] rounded-2xl rounded-br-sm border border-[#8CFC6F]/45 bg-[#18211F] px-4 py-3 text-sm leading-relaxed text-[#EEF5F1]'
        : 'max-w-[34rem] whitespace-pre-line rounded-2xl rounded-tl-sm border border-[#424947] bg-[#131B19] px-4 py-3 text-sm leading-relaxed text-[#EEF5F1]';

    bubble.textContent = sender === 'bot' ? cleanChatText(text) : text;

    if (sender === 'user') {
        wrapper.appendChild(bubble);
    } else {
        wrapper.appendChild(avatar);
        wrapper.appendChild(bubble);
    }

    chatMessages.appendChild(wrapper);
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

function showTypingIndicator() {
    const typingWrapper = document.createElement('div');
    typingWrapper.className = 'flex items-start gap-3';
    typingWrapper.id = 'typingIndicator';

    const avatar = document.createElement('div');
    avatar.className = 'mt-1 flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-full border border-[#8CFC6F]/45 bg-[#131B19]';
    avatar.innerHTML = '<img src="{{ asset('images/chatbot-avatar-peri.png') }}" alt="Avatar Peri Nirmala" width="36" height="36" class="h-full w-full rounded-full object-cover">';

    const bubble = document.createElement('div');
    bubble.className = 'rounded-2xl rounded-tl-sm border border-[#424947] bg-[#131B19] px-4 py-3 text-xs font-mono-telemetry uppercase tracking-wider text-[#8CFC6F]';
    bubble.textContent = 'Peri Nirmala sedang menyusun jawaban...';

    typingWrapper.appendChild(avatar);
    typingWrapper.appendChild(bubble);
    chatMessages.appendChild(typingWrapper);
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

function removeTypingIndicator() {
    const indicator = document.getElementById('typingIndicator');
    if (indicator) indicator.remove();
}

async function sendChat() {
    const message = chatInput.value.trim();
    if (message === '') return;

    addChatBubble(message, 'user');
    chatInput.value = '';
    chatStatus.textContent = 'Menunggu jawaban asisten (maksimal 1 menit)...';
    showTypingIndicator();
    chatSendBtn.disabled = true;

    try {
        const response = await fetch(CHAT_ENDPOINT, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ message: message })
        });

        const raw = await response.text();
        let data;

        try {
            data = JSON.parse(raw);
        } catch (_) {
            throw new Error('Respons server bukan JSON valid: ' + raw);
        }

        if (!response.ok) {
            throw new Error(data.detail ?? data.message ?? 'Layanan FastAPI belum merespons.');
        }

        removeTypingIndicator();
        addChatBubble(data.reply ?? 'Tidak ada balasan.', 'bot');
        chatStatus.textContent = 'Balasan diterima.';
    } catch (error) {
        console.error(error);
        removeTypingIndicator();
        addChatBubble('Layanan asisten belum dapat dijangkau: ' + error.message, 'bot');
        chatStatus.textContent = error.message;
    } finally {
        chatSendBtn.disabled = false;
    }
}

chatSendBtn.addEventListener('click', sendChat);

chatInput.addEventListener('keydown', function (e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        sendChat();
    }
});

document.querySelectorAll('[data-quick-prompt]').forEach((chip) => {
    chip.addEventListener('click', () => {
        chatInput.value = chip.getAttribute('data-quick-prompt') || '';
        sendChat();
    });
});
</script>
@endsection
