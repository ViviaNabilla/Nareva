@extends('layouts.nareva')
@section('title', 'Panel Konselor')
@section('content')
@php
  $user = auth()->user();
  $mySessions = $mySessions->sortBy(fn ($s) => $s->status === 'closed' ? 1 : 0)->values();
@endphp

{{-- Header sapaan --}}
<div class="flex items-center gap-4 mb-6">
  <span class="w-14 h-14 shrink-0 rounded-full bg-gradient-to-br from-violet-500 to-teal-400 text-white text-xl font-extrabold grid place-items-center shadow-lg shadow-violet-300/40">
    {{ Str::upper(Str::substr($user->name, 0, 1)) }}
  </span>
  <div>
    <h1 class="text-2xl font-extrabold text-slate-800 leading-tight">Halo, {{ $user->name }} 👋</h1>
    <div class="mt-1 flex flex-wrap items-center gap-2 text-sm text-slate-400">
      <span>Panel Konselor</span>
      @if ($user->specialization)
        <span class="text-slate-300">•</span>
        <span class="text-xs font-semibold rounded-full px-3 py-0.5 bg-violet-100 text-violet-700">{{ $user->specialization }}</span>
      @endif
    </div>
  </div>
</div>

{{-- Ringkasan --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-5">
  <div class="rounded-2xl bg-rose-50 ring-1 ring-rose-100 px-4 py-3">
    <div class="text-2xl font-extrabold text-rose-600">{{ $queue->count() }}</div>
    <div class="text-xs text-rose-500">Antrean umum</div>
  </div>
  <div class="rounded-2xl bg-violet-50 ring-1 ring-violet-100 px-4 py-3">
    <div class="text-2xl font-extrabold text-violet-600">{{ $mySessions->where('status', '!=', 'closed')->count() }}</div>
    <div class="text-xs text-violet-500">Sesi berjalan</div>
  </div>
  <div class="rounded-2xl bg-amber-50 ring-1 ring-amber-100 px-4 py-3">
    <div class="text-2xl font-extrabold text-amber-600">{{ $pending->count() }}</div>
    <div class="text-xs text-amber-600">Permintaan jadwal</div>
  </div>
  <div class="rounded-2xl bg-teal-50 ring-1 ring-teal-100 px-4 py-3">
    <div class="text-2xl font-extrabold text-teal-600">{{ $confirmed->count() }}</div>
    <div class="text-xs text-teal-600">Jadwal saya</div>
  </div>
</div>

<div class="grid md:grid-cols-2 gap-4 mb-4">

  {{-- Antrean umum --}}
  <div class="bg-white rounded-3xl p-6 shadow-sm ring-1 ring-slate-100">
    <h2 class="font-bold text-slate-700 mb-3">Antrean umum <span class="text-slate-300 font-medium">({{ $queue->count() }})</span></h2>
    @forelse ($queue as $s)
      <a href="{{ route('counselor.show', $s) }}" class="flex items-center gap-3 py-2.5 px-2 -mx-2 rounded-xl hover:bg-rose-50/60 transition">
        <span class="w-9 h-9 shrink-0 rounded-full bg-rose-100 text-rose-600 text-sm font-bold grid place-items-center">{{ Str::upper(Str::substr($s->user->name, 0, 1)) }}</span>
        <div class="min-w-0 flex-1">
          <div class="font-medium text-sm text-slate-700 truncate">{{ $s->user->name }}</div>
          <div class="text-xs text-rose-500 truncate">{{ $s->escalation_reason }} · {{ $s->updated_at->locale('id')->diffForHumans() }}</div>
        </div>
        <span class="text-slate-300">›</span>
      </a>
    @empty
      <p class="text-sm text-slate-400 py-4 text-center">Antrean kosong 🎉</p>
    @endforelse
  </div>

  {{-- Sesi saya --}}
  <div class="bg-white rounded-3xl p-6 shadow-sm ring-1 ring-slate-100">
    <h2 class="font-bold text-slate-700 mb-3">Sesi saya <span class="text-slate-300 font-medium">({{ $mySessions->count() }})</span></h2>
    @forelse ($mySessions as $s)
      @php $selesai = $s->status === 'closed'; @endphp
      <a href="{{ route('counselor.show', $s) }}" class="flex items-center gap-3 py-2.5 px-2 -mx-2 rounded-xl hover:bg-violet-50/60 transition {{ $selesai ? 'opacity-60' : '' }}">
        <span class="w-9 h-9 shrink-0 rounded-full bg-violet-100 text-violet-600 text-sm font-bold grid place-items-center">{{ Str::upper(Str::substr($s->user->name, 0, 1)) }}</span>
        <div class="min-w-0 flex-1">
          <div class="font-medium text-sm text-slate-700 truncate">{{ $s->user->name }}</div>
          <div class="text-xs text-slate-400">{{ $s->updated_at->locale('id')->diffForHumans() }}</div>
        </div>
        <span class="text-xs font-medium px-2.5 py-0.5 rounded-full {{ $selesai ? 'bg-slate-100 text-slate-500' : 'bg-violet-100 text-violet-700' }}">
          {{ $selesai ? 'Selesai' : 'Berjalan' }}
        </span>
      </a>
    @empty
      <p class="text-sm text-slate-400 py-4 text-center">Belum ada sesi.</p>
    @endforelse
  </div>
</div>

<div class="grid md:grid-cols-2 gap-4">

  {{-- Permintaan jadwal --}}
  <div class="bg-white rounded-3xl p-6 shadow-sm ring-1 ring-slate-100">
    <h2 class="font-bold text-slate-700 mb-3">Permintaan jadwal <span class="text-slate-300 font-medium">({{ $pending->count() }})</span></h2>
    @forelse ($pending as $a)
      <div class="flex items-center justify-between gap-3 py-2.5 border-b border-slate-100 last:border-0">
        <div class="min-w-0">
          <div class="text-sm font-medium text-slate-700 truncate">{{ $a->user->name }} — {{ $a->topic }}</div>
          <div class="text-xs text-slate-400">{{ $a->scheduled_at->translatedFormat('d M Y, H:i') }}</div>
        </div>
        <form method="POST" action="{{ route('counselor.confirm', $a) }}">@csrf
          <button class="text-xs font-semibold bg-gradient-to-r from-teal-600 to-teal-500 hover:opacity-90 text-white rounded-lg px-3 py-1.5 shadow-sm transition">Konfirmasi</button>
        </form>
      </div>
    @empty
      <p class="text-sm text-slate-400 py-4 text-center">Tidak ada permintaan.</p>
    @endforelse
  </div>

  {{-- Jadwal saya --}}
  <div class="bg-white rounded-3xl p-6 shadow-sm ring-1 ring-slate-100">
    <h2 class="font-bold text-slate-700 mb-3">Jadwal saya <span class="text-slate-300 font-medium">({{ $confirmed->where('status', 'confirmed')->count() }})</span></h2>
    @forelse ($confirmed as $a)
      @php $selesai = $a->status === 'completed'; @endphp
      <div class="flex items-center justify-between gap-3 py-2.5 border-b border-slate-100 last:border-0 {{ $selesai ? 'opacity-60' : '' }}">
        <div class="min-w-0">
          <div class="text-sm font-medium text-slate-700 truncate">{{ $a->user->name }} — {{ $a->topic }}</div>
          <div class="text-xs {{ $selesai ? 'text-slate-400' : 'text-teal-600' }}">{{ $a->scheduled_at->translatedFormat('d M Y, H:i') }}</div>
        </div>

        @if ($selesai)
          <span class="text-xs font-medium px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-500 shrink-0">Selesai</span>
        @else
          <form method="POST" action="{{ route('counselor.complete', $a) }}"
                onsubmit="return confirm('Tandai jadwal ini selesai?')" class="shrink-0">@csrf
            <button class="text-xs font-semibold bg-teal-50 hover:bg-teal-100 text-teal-700 ring-1 ring-teal-100 rounded-lg px-3 py-1.5 transition">✓ Selesai</button>
          </form>
        @endif
      </div>
    @empty
      <p class="text-sm text-slate-400 py-4 text-center">Belum ada jadwal terkonfirmasi.</p>
    @endforelse
  </div>
</div>
@endsection