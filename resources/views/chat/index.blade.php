@extends('layouts.nareva')
@section('title', 'Chat Nareva')
@section('content')
<div class="max-w-2xl mx-auto">

  <div class="text-xs bg-amber-50 ring-1 ring-amber-100 text-amber-800 rounded-xl p-3 mb-3 text-center">
    Nareva adalah asisten AI pendamping, <b>bukan pengganti psikolog atau psikiater</b>.
  </div>

  {{-- Tinggi mengikuti layar; ubah 12rem kalau mau lebih pendek/panjang --}}
  <div class="rounded-3xl bg-white shadow-2xl shadow-teal-200/40 ring-1 ring-slate-100 overflow-hidden flex flex-col h-[calc(100vh-12rem)] min-h-[460px]">

    {{-- Header --}}
    <div class="relative overflow-hidden px-5 py-4 bg-gradient-to-r from-teal-500 via-teal-500 to-violet-500 text-white">
      <div class="pointer-events-none absolute -top-10 -right-6 w-40 h-40 rounded-full bg-white/15 blur-2xl"></div>
      <div class="relative flex items-center gap-3">
        <span class="relative">
          <span class="w-11 h-11 rounded-full bg-white/20 ring-2 ring-white/50 font-extrabold grid place-items-center">N</span>
          <span class="absolute bottom-0 right-0 w-3 h-3 rounded-full bg-emerald-300 ring-2 ring-white"></span>
        </span>
        <div>
          <div class="font-extrabold leading-tight">Nareva</div>
          <div class="text-xs text-white/80">Siap mendengarkan kapan saja</div>
        </div>
      </div>
    </div>

    {{-- Pesan --}}
    <div id="chatbox"
        data-uuid="{{ $session->uuid }}"
        data-last-id="{{ $messages->last()->id ?? 0 }}"
        data-send-url="{{ route('chat.send') }}"
        data-poll-url="{{ route('chat.poll') }}"
        class="flex-1 overflow-y-auto p-5 space-y-3 bg-gradient-to-b from-teal-50/70 via-white to-violet-50/50"
        style="background-image: radial-gradient(circle at 1px 1px, rgb(20 184 166 / .10) 1px, transparent 0); background-size: 22px 22px;">

        <div class="msg-row flex items-end gap-2">
          <span class="w-8 h-8 shrink-0 rounded-full bg-gradient-to-br from-teal-400 to-violet-400 text-white text-xs font-bold grid place-items-center shadow-sm">N</span>
          <div class="px-4 py-2.5 rounded-2xl rounded-bl-md bg-white ring-1 ring-slate-100 shadow-sm max-w-[80%]">Halo, aku Nareva 💛 Ceritain aja apa yang lagi kamu rasain, aku dengerin.</div>
        </div>

        @foreach ($messages as $m)
          @if ($m->sender === 'user')
            <div class="msg-row flex justify-end">
              <div class="px-4 py-2.5 rounded-2xl rounded-br-md bg-gradient-to-br from-teal-600 to-teal-500 text-white shadow-md shadow-teal-300/40 max-w-[80%]">{{ $m->body }}</div>
            </div>
          @else
            <div class="msg-row flex items-end gap-2">
              <span class="w-8 h-8 shrink-0 rounded-full bg-gradient-to-br {{ $m->sender === 'counselor' ? 'from-violet-500 to-violet-400' : 'from-teal-400 to-violet-400' }} text-white text-xs font-bold grid place-items-center shadow-sm">{{ $m->sender === 'counselor' ? 'K' : 'N' }}</span>
              <div class="px-4 py-2.5 rounded-2xl rounded-bl-md shadow-sm max-w-[80%] {{ $m->sender === 'counselor' ? 'bg-violet-100 ring-1 ring-violet-200' : 'bg-white ring-1 ring-slate-100' }}">
                @if ($m->sender === 'counselor')<div class="text-[10px] font-bold text-violet-600">Konselor sebaya</div>@endif
                {{ $m->body }}
              </div>
            </div>
          @endif
        @endforeach
    </div>

    {{-- Input --}}
    <div class="p-4 border-t border-slate-100 bg-white">
      @if ($messages->where('sender', 'user')->isEmpty())
        <div id="chips" class="flex flex-wrap gap-2 mb-3">
          @foreach (['Aku lagi sedih', 'Aku capek banget', 'Aku butuh teman ngobrol'] as $q)
            <button type="button" data-q="{{ $q }}" class="chip text-xs font-medium text-teal-700 bg-teal-50 hover:bg-teal-100 ring-1 ring-teal-100 rounded-full px-3 py-1.5 transition">{{ $q }}</button>
          @endforeach
        </div>
      @endif

      <div class="flex items-center gap-2">
        <input id="msg" autocomplete="off" placeholder="Tulis pesan..."
               class="flex-1 rounded-full border-slate-200 bg-slate-50 px-5 focus:bg-white focus:border-teal-400 focus:ring-teal-400">
        <button id="send" title="Kirim" class="w-11 h-11 shrink-0 rounded-full bg-gradient-to-br from-teal-500 to-violet-500 hover:scale-105 text-white text-lg shadow-lg shadow-teal-400/40 transition">➤</button>
      </div>
    </div>
  </div>
</div>

<script>
const box = document.getElementById('chatbox');
const input = document.getElementById('msg');
const csrf = document.querySelector('meta[name=csrf-token]').content;

const uuid = box.dataset.uuid;
const sendUrl = box.dataset.sendUrl;
const pollUrl = box.dataset.pollUrl;
let lastId = Number(box.dataset.lastId);

box.scrollTop = box.scrollHeight;

function bubble(text, who) {
  const row = document.createElement('div');
  row.className = 'msg-row flex items-end gap-2 ' + (who === 'user' ? 'justify-end' : '');

  if (who !== 'user') {
    const av = document.createElement('span');
    av.className = 'w-8 h-8 shrink-0 rounded-full bg-gradient-to-br text-white text-xs font-bold grid place-items-center shadow-sm ' +
      (who === 'counselor' ? 'from-violet-500 to-violet-400' : 'from-teal-400 to-violet-400');
    av.textContent = who === 'counselor' ? 'K' : 'N';
    row.appendChild(av);
  }

  const b = document.createElement('div');
  b.className = 'px-4 py-2.5 rounded-2xl max-w-[80%] ' +
    (who === 'user' ? 'rounded-br-md bg-gradient-to-br from-teal-600 to-teal-500 text-white shadow-md shadow-teal-300/40'
    : who === 'counselor' ? 'rounded-bl-md bg-violet-100 ring-1 ring-violet-200 shadow-sm'
    : 'rounded-bl-md bg-white ring-1 ring-slate-100 shadow-sm');

  if (who === 'counselor') {
    const tag = document.createElement('div');
    tag.className = 'text-[10px] font-bold text-violet-600';
    tag.textContent = 'Konselor sebaya';
    b.appendChild(tag);
    b.appendChild(document.createTextNode(text));
  } else {
    b.textContent = text;
  }

  row.appendChild(b); box.appendChild(row); box.scrollTop = box.scrollHeight;
  return b;
}

// indikator mengetik (tiga titik)
function typingBubble() {
  const b = bubble('', 'ai');
  b.innerHTML = '<span class="inline-flex gap-1 py-1">' +
    '<span class="w-2 h-2 rounded-full bg-slate-300 animate-bounce"></span>' +
    '<span class="w-2 h-2 rounded-full bg-slate-300 animate-bounce [animation-delay:.15s]"></span>' +
    '<span class="w-2 h-2 rounded-full bg-slate-300 animate-bounce [animation-delay:.3s]"></span></span>';
  return b;
}

async function send() {
  const text = input.value.trim();
  if (!text) return;
  input.value = '';
  document.getElementById('chips')?.remove();
  bubble(text, 'user');
  const typing = typingBubble();
  try {
    const res = await fetch(sendUrl, {
      method: 'POST',
      headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json'},
      body: JSON.stringify({session_uuid: uuid, message: text})
    });
    const data = await res.json();
    // kalau konselor sudah menangani, tidak ada balasan otomatis
    if (data.reply === null) { typing.closest('.msg-row').remove(); return; }
    typing.textContent = data.reply || 'Maaf, terjadi kesalahan.';
    if (data.ai_message_id) lastId = Math.max(lastId, data.ai_message_id);
    if (data.crisis) bubble('Kamu nggak sendirian. Konselor sebaya akan segera menghubungimu. Jika darurat, hubungi 119 ext. 8.', 'ai');
  } catch (e) {
    typing.textContent = 'Koneksi bermasalah. Coba lagi ya.';
  }
  box.scrollTop = box.scrollHeight;
}

document.getElementById('send').onclick = send;
input.addEventListener('keydown', e => { if (e.key === 'Enter') send(); });

// saran kalimat pembuka: klik untuk mengisi kolom pesan
document.querySelectorAll('.chip').forEach(c => c.onclick = () => { input.value = c.dataset.q; input.focus(); });

// Cek balasan konselor tiap 5 detik
setInterval(async () => {
  try {
    const r = await fetch(pollUrl + '?session_uuid=' + uuid + '&after=' + lastId, {headers: {'Accept': 'application/json'}});
    (await r.json()).forEach(m => { bubble(m.body, 'counselor'); lastId = Math.max(lastId, m.id); });
  } catch (e) {}
}, 5000);
</script>
@endsection