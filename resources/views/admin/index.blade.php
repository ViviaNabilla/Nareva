@extends('layouts.nareva')
@section('title', 'Panel Admin')
@section('content')
<h1 class="text-2xl font-bold mb-6">Panel Admin</h1>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
  @foreach ([['Mahasiswa', $stats['mahasiswa'], 'text-teal-600'], ['Konselor', $stats['konselor'], 'text-violet-600'],
             ['Sesi eskalasi', $stats['eskalasi'], 'text-rose-600'], ['Jadwal pending', $stats['jadwal'], 'text-amber-600']] as [$label, $val, $color])
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
      <div class="text-sm text-slate-500">{{ $label }}</div>
      <div class="text-3xl font-bold {{ $color }}">{{ $val }}</div>
    </div>
  @endforeach
</div>

<div class="grid md:grid-cols-2 gap-4">
  <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
    <h2 class="font-semibold mb-3">Data Konselor</h2>
    @foreach ($counselors as $c)
      <div class="flex items-start justify-between py-2 border-b border-slate-50">
        <div>
          <div class="font-medium text-sm">{{ $c->name }}</div>
          <div class="text-xs text-violet-600">{{ $c->specialization ?? '-' }}</div>
          <div class="text-xs text-slate-400">{{ $c->email }}</div>
        </div>
        <form method="POST" action="{{ route('admin.counselors.destroy', $c) }}"
              onsubmit="return confirm('Hapus konselor ini?')">@csrf @method('DELETE')
          <button class="text-xs text-rose-500">Hapus</button>
        </form>
      </div>
    @endforeach

    <form method="POST" action="{{ route('admin.counselors.store') }}" class="mt-4 space-y-2">@csrf
      <div class="text-sm font-semibold">Tambah konselor</div>
      <input name="name" required placeholder="Nama" class="w-full rounded-xl border-slate-200 text-sm">
      <input name="email" type="email" required placeholder="Email" class="w-full rounded-xl border-slate-200 text-sm">
      <input name="specialization" placeholder="Spesialisasi (opsional)" class="w-full rounded-xl border-slate-200 text-sm">
      <input name="password" type="password" required placeholder="Password (min. 8 karakter)" class="w-full rounded-xl border-slate-200 text-sm">
      <button class="bg-violet-600 text-white rounded-xl px-4 py-2 text-sm">Tambah</button>
    </form>
  </div>

  <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
    <h2 class="font-semibold mb-3">Data Mahasiswa</h2>
    @forelse ($students as $s)
      <div class="flex items-center justify-between py-2 border-b border-slate-50">
        <div>
          <div class="font-mediuphp artisan migrate:fresh --seedm text-sm">{{ $s->name }}</div>
          <div class="text-xs text-slate-400">{{ $s->email }}</div>
        </div>
        <div class="text-xs text-slate-500">{{ $s->appointments_count }} jadwal</div>
      </div>
    @empty
      <p class="text-sm text-slate-400">Belum ada mahasiswa.</p>
    @endforelse
  </div>
</div>
@endsection