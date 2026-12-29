@extends('layouts.nareva')
@section('title', 'Jadwal Konseling')
@section('content')
<h1 class="text-2xl font-bold mb-6">Jadwal Konseling</h1>

<div class="grid md:grid-cols-2 gap-4">
  <form method="POST" action="{{ route('appointments.store') }}"
        class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 space-y-3">
    @csrf
    <h2 class="font-semibold">Buat janji baru</h2>
    <input type="datetime-local" name="scheduled_at" required
           class="w-full rounded-xl border-slate-200">
    <input name="topic" required maxlength="150"
           placeholder="Topik singkat (mis. stres skripsi)"
           class="w-full rounded-xl border-slate-200">
    <button class="bg-teal-600 hover:bg-teal-700 text-white rounded-xl px-4 py-2 font-medium">Ajukan</button>
  </form>

  <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
    <h2 class="font-semibold mb-3">Riwayat</h2>

    @forelse ($appointments as $a)
      <div class="flex items-center justify-between py-2 border-b border-slate-50 last:border-0">
        <div>
          <div class="font-medium text-sm">{{ $a->topic }}</div>
          <div class="text-xs text-slate-400">{{ $a->scheduled_at->translatedFormat('d M Y, H:i') }}</div>
        </div>
        <div class="flex items-center gap-2">
          <span class="text-xs px-2 py-1 rounded-full {{ ['pending' => 'bg-amber-100 text-amber-700', 'confirmed' => 'bg-teal-100 text-teal-700', 'cancelled' => 'bg-slate-100 text-slate-500'][$a->status] }}">
            {{ $a->status }}
          </span>
          @if ($a->status !== 'cancelled')
            <form method="POST" action="{{ route('appointments.destroy', $a) }}">
              @csrf
              @method('DELETE')
              <button class="text-xs text-rose-500">Batal</button>
            </form>
          @endif
        </div>
      </div>
    @empty
      <p class="text-sm text-slate-400">Belum ada jadwal.</p>
    @endforelse
  </div>
</div>
@endsection