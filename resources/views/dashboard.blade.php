@extends('layouts.nareva')
@section('title', 'Dashboard')
@section('content')
@php
  $jam = now()->hour;
  $salam = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));
@endphp
<h1 class="text-2xl font-bold">{{ $salam }}, {{ Str::of(auth()->user()->name)->before(' ') }} 👋</h1>
<p class="text-slate-500 mb-6">Gimana perasaanmu hari ini?</p>

<div class="grid md:grid-cols-3 gap-4 mb-6">
  <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
    <div class="text-sm text-slate-500">Pesan ke Nareva</div>
    <div class="text-3xl font-bold text-teal-600">{{ $chatCount }}</div>
  </div>
  <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
    <div class="text-sm text-slate-500">Mood hari ini</div>
    <div class="text-3xl">{{ $todayMood ? ['','😞','😕','😐','🙂','😄'][$todayMood->mood] : '—' }}</div>
  </div>
  <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
    <div class="text-sm text-slate-500">Jadwal berikutnya</div>
    <div class="font-semibold">{{ $nextAppointment ? $nextAppointment->scheduled_at->translatedFormat('d M Y, H:i') : 'Belum ada' }}</div>
  </div>
</div>

<div class="grid md:grid-cols-2 gap-4">
  <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
    <h2 class="font-semibold mb-3">Check-in mood</h2>
    <form method="POST" action="{{ route('mood.store') }}" class="space-y-3">@csrf
      <div class="flex gap-2">
        @foreach ([1 => '😞', 2 => '😕', 3 => '😐', 4 => '🙂', 5 => '😄'] as $v => $e)
          <label class="cursor-pointer">
            <input type="radio" name="mood" value="{{ $v }}" class="peer sr-only" required @checked($todayMood?->mood === $v)>
            <span class="text-3xl p-2 rounded-xl block peer-checked:bg-teal-100 hover:bg-slate-50">{{ $e }}</span>
          </label>
        @endforeach
      </div>
      <input name="note" maxlength="150" value="{{ $todayMood?->note }}" placeholder="Catatan singkat (opsional)" class="w-full rounded-xl border-slate-200 text-sm">
      <button class="bg-teal-600 hover:bg-teal-700 text-white rounded-xl px-4 py-2 text-sm font-medium">Simpan</button>
    </form>
  </div>

  <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
    <h2 class="font-semibold mb-3">Mood 7 hari terakhir</h2>
    @if ($moods->isEmpty())
      <p class="text-sm text-slate-400">Belum ada data. Mulai check-in hari ini ya.</p>
    @else
      @php $tinggi = [1 => 'h-[20%]', 2 => 'h-[40%]', 3 => 'h-[60%]', 4 => 'h-[80%]', 5 => 'h-full']; @endphp
      <div class="flex items-end gap-2 h-32">
        @foreach ($moods as $m)
          <div class="flex-1 h-full flex flex-col justify-end items-center gap-1">
            <div class="w-full max-w-[3rem] mx-auto rounded-t-lg bg-gradient-to-t from-teal-400 to-violet-300 {{ $tinggi[$m->mood] }}"></div>
            <span class="text-[10px] text-slate-400">{{ $m->logged_on->format('d/m') }}</span>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</div>

<div class="mt-6 bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
  <h2 class="font-semibold mb-2">🌿 Tips tenang 1 menit</h2>
  <p class="text-sm text-slate-500">Coba teknik grounding 5-4-3-2-1: sebutkan 5 hal yang kamu lihat, 4 yang kamu sentuh, 3 yang kamu dengar, 2 yang kamu cium, dan 1 yang kamu rasakan. Tarik napas pelan di antaranya.</p>
</div>

<a href="{{ route('chat') }}" class="mt-6 block rounded-2xl bg-gradient-to-r from-teal-500 to-violet-500 text-white p-6 shadow">
  <div class="text-lg font-bold">Ngobrol dengan Nareva 💬</div>
  <div class="text-sm opacity-90">Ruang aman untuk bercerita. Kalau perlu, kamu akan dihubungkan ke konselor sebaya.</div>
</a>
@endsection