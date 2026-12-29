@extends('layouts.nareva')
@section('title', 'Jadwal Konseling')
@section('content')
@php
  $status = [
    'pending'   => ['Menunggu',     'bg-amber-100 text-amber-700'],
    'confirmed' => ['Dikonfirmasi', 'bg-teal-100 text-teal-700'],
    'cancelled' => ['Dibatalkan',   'bg-slate-100 text-slate-500'],
  ];
@endphp

<div class="max-w-2xl mx-auto">

  <h1 class="text-2xl font-extrabold text-slate-800 mb-5">Jadwal Konseling</h1>

  {{-- Form --}}
  <form method="POST" action="{{ route('appointments.store') }}"
        class="rounded-3xl bg-white shadow-xl shadow-teal-200/30 ring-1 ring-slate-100 p-5">
    @csrf
    <div class="grid sm:grid-cols-2 gap-3">
      <div>
        <label for="scheduled_at" class="block text-xs font-semibold text-slate-500 mb-1">Tanggal &amp; jam</label>
        <input id="scheduled_at" type="datetime-local" name="scheduled_at" required
               min="{{ now()->format('Y-m-d\TH:i') }}" value="{{ old('scheduled_at') }}"
               class="w-full rounded-xl border-slate-200 bg-slate-50 focus:bg-white focus:border-teal-400 focus:ring-teal-400">
        @error('scheduled_at')<p class="text-xs text-rose-500 mt-1">{{ $message }}</p>@enderror
      </div>
      <div>
        <label for="topic" class="block text-xs font-semibold text-slate-500 mb-1">Topik</label>
        <input id="topic" name="topic" required maxlength="150" value="{{ old('topic') }}"
               placeholder="mis. stres skripsi"
               class="w-full rounded-xl border-slate-200 bg-slate-50 focus:bg-white focus:border-teal-400 focus:ring-teal-400">
        @error('topic')<p class="text-xs text-rose-500 mt-1">{{ $message }}</p>@enderror
      </div>
    </div>
    <button class="mt-4 w-full bg-gradient-to-r from-teal-600 to-violet-500 hover:opacity-90 text-white rounded-xl py-2.5 font-semibold shadow-sm transition">
      Ajukan janji
    </button>
  </form>

  {{-- Riwayat --}}
  <h2 class="mt-8 mb-3 text-sm font-bold text-slate-500 uppercase tracking-wide">Riwayat</h2>

  <div class="space-y-2">
    @forelse ($appointments as $a)
      @php [$label, $warna] = $status[$a->status] ?? [$a->status, 'bg-slate-100 text-slate-500']; @endphp
      <div class="flex items-center justify-between gap-3 rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm px-4 py-3">
        <div class="min-w-0">
          <div class="text-sm font-medium text-slate-700 truncate">{{ $a->topic }}</div>
          <div class="text-xs text-slate-400">{{ $a->scheduled_at->translatedFormat('d M Y, H:i') }}</div>
        </div>
        <div class="flex items-center gap-3 shrink-0">
          <span class="text-xs font-medium px-2.5 py-1 rounded-full {{ $warna }}">{{ $label }}</span>
          @if ($a->status !== 'cancelled')
            <form method="POST" action="{{ route('appointments.destroy', $a) }}" data-confirm>
              @csrf
              @method('DELETE')
              <button class="text-xs text-rose-500 hover:text-rose-700">Batalkan</button>
            </form>
          @endif
        </div>
      </div>
    @empty
      <div class="text-center text-sm text-slate-400 py-8">Belum ada jadwal. Buat janji pertamamu di atas 📅</div>
    @endforelse
  </div>
</div>

{{-- Modal konfirmasi --}}
<dialog id="confirm-dialog" class="m-auto w-[90%] max-w-sm rounded-3xl p-0 shadow-2xl ring-1 ring-slate-100 backdrop:bg-slate-900/40 backdrop:backdrop-blur-sm">
  <div class="p-6 text-center">
    <div class="w-12 h-12 mx-auto rounded-full bg-rose-50 text-rose-500 text-xl grid place-items-center">📅</div>
    <h3 class="mt-3 text-lg font-extrabold text-slate-800">Batalkan janji ini?</h3>
    <p class="mt-1 text-sm text-slate-400">Janji yang dibatalkan tidak bisa diaktifkan lagi. Kamu bisa membuat janji baru kapan saja.</p>
    <div class="mt-5 flex gap-2">
      <button type="button" id="confirm-no" class="flex-1 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-semibold py-2.5 transition">Tidak</button>
      <button type="button" id="confirm-yes" class="flex-1 rounded-xl bg-rose-500 hover:bg-rose-600 text-white font-semibold py-2.5 transition">Ya, batalkan</button>
    </div>
  </div>
</dialog>

<script>
  const dialog = document.getElementById('confirm-dialog');
  let pendingForm = null;

  document.querySelectorAll('form[data-confirm]').forEach(form => {
    form.addEventListener('submit', e => {
      e.preventDefault();
      pendingForm = form;
      dialog.showModal();
    });
  });

  document.getElementById('confirm-no').onclick = () => { pendingForm = null; dialog.close(); };
  document.getElementById('confirm-yes').onclick = () => { dialog.close(); if (pendingForm) pendingForm.submit(); };

  // klik di luar kotak untuk menutup
  dialog.addEventListener('click', e => { if (e.target === dialog) dialog.close(); });
</script>
@endsection