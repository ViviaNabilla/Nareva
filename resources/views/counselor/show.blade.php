@extends('layouts.nareva')
@section('title', 'Sesi')
@section('content')
@php
  $nama  = $session->user->name;
  $tutup = $session->status === 'closed';
@endphp

<div class="max-w-2xl mx-auto">

  {{-- Kartu chat (tinggi mengikuti layar; ubah 13rem kalau mau lebih pendek/panjang) --}}
  <div class="rounded-3xl bg-white shadow-xl shadow-violet-200/40 ring-1 ring-slate-100 overflow-hidden flex flex-col h-[calc(100vh-13rem)] min-h-[420px]">

    {{-- Header --}}
    <div class="relative overflow-hidden px-5 py-3.5 bg-gradient-to-r from-violet-600 via-violet-500 to-teal-500 text-white">
      <div class="pointer-events-none absolute -top-10 -right-6 w-40 h-40 rounded-full bg-white/15 blur-2xl"></div>
      <div class="relative flex items-center gap-3">
        <span class="w-11 h-11 shrink-0 rounded-full bg-white/20 ring-2 ring-white/50 font-extrabold grid place-items-center">
          {{ Str::upper(Str::substr($nama, 0, 1)) }}
        </span>
        <div class="flex-1 min-w-0">
          <div class="font-extrabold leading-tight truncate">Sesi: {{ $nama }}</div>
          <div class="text-xs text-white/80">{{ $tutup ? 'Selesai' : 'Berjalan' }}</div>
        </div>
        <span class="text-xs font-semibold rounded-full px-3 py-1 {{ $tutup ? 'bg-white/20 text-white' : 'bg-white text-violet-700' }}">
          {{ $tutup ? 'Selesai' : 'Berjalan' }}
        </span>
      </div>
    </div>

    {{-- Pesan --}}
    <div id="msgs" data-tutup="{{ $tutup ? '1' : '0' }}" class="flex-1 overflow-y-auto p-5 space-y-3 bg-gradient-to-b from-violet-50/60 via-white to-teal-50/40">
      @foreach ($messages as $m)
        @php
          $isKonselor = $m->sender === 'counselor';
          $label = ['user' => $nama, 'ai' => 'Nareva (AI)', 'counselor' => 'Kamu'][$m->sender] ?? $m->sender;
          $warna = [
            'user'      => 'bg-white text-slate-700 ring-1 ring-slate-100 shadow-sm rounded-bl-sm',
            'ai'        => 'bg-teal-50 text-teal-900 ring-1 ring-teal-100 shadow-sm rounded-bl-sm',
            'counselor' => 'bg-gradient-to-br from-violet-600 to-violet-500 text-white shadow-md shadow-violet-300/40 rounded-br-sm',
          ][$m->sender] ?? 'bg-white text-slate-700';
        @endphp
        <div class="flex {{ $isKonselor ? 'justify-end' : '' }}">
          <div class="max-w-[80%]">
            <div class="px-4 py-2.5 rounded-2xl text-sm leading-relaxed {{ $warna }} {{ $m->is_crisis ? 'ring-2 ring-rose-300' : '' }}">
              <div class="text-[10px] font-semibold mb-0.5 {{ $isKonselor ? 'text-violet-100' : 'text-slate-400' }}">
                {{ $label }}{{ $m->is_crisis ? ' · ⚠ krisis' : '' }}
              </div>
              {{ $m->body }}
            </div>
            <div class="text-[10px] text-slate-300 mt-1 {{ $isKonselor ? 'text-right' : '' }}">{{ $m->created_at->format('H:i') }}</div>
          </div>
        </div>
      @endforeach
    </div>

    {{-- Input --}}
    <div class="p-3 border-t border-slate-100 bg-white">
      @if ($tutup)
        <div class="text-center text-sm text-slate-400 py-2">Sesi ini sudah ditutup.</div>
      @else
        <form method="POST" action="{{ route('counselor.reply', $session) }}" class="flex gap-2">@csrf
          <input id="body" name="body" required autocomplete="off" autofocus placeholder="Tulis balasan..."
                 class="flex-1 rounded-xl border-slate-200 bg-slate-50 focus:bg-white focus:border-violet-400 focus:ring-violet-400">
          <button class="bg-gradient-to-r from-violet-600 to-teal-500 hover:from-violet-700 hover:to-teal-600 text-white rounded-xl px-6 font-semibold shadow-sm transition">Kirim</button>
        </form>
      @endif
    </div>
  </div>

  {{-- Tutup sesi di bawah, tengah --}}
  @unless ($tutup)
    <form method="POST" action="{{ route('counselor.close', $session) }}" class="mt-3 text-center"
          onsubmit="return confirm('Tutup sesi ini? Mahasiswa akan kembali ke chat dengan Nareva.')">@csrf
      <button class="text-sm text-slate-400 hover:text-rose-600 transition">Tutup sesi</button>
    </form>
  @endunless
</div>

<script>
  const msgs = document.getElementById('msgs');
  msgs.scrollTop = msgs.scrollHeight;

  const tutup = msgs.dataset.tutup === '1';

  // muat ulang tiap 10 detik (hanya kalau kolom balasan kosong) supaya pesan mahasiswa muncul
  if (!tutup) {
    setInterval(() => {
      const f = document.getElementById('body');
      if (f && !f.value) location.reload();
    }, 10000);
  }
</script>
@endsection