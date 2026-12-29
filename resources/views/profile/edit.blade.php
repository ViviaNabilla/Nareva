@extends('layouts.nareva')
@section('title', 'Profil')
@section('content')
@php
  $badge = [
    'mahasiswa' => ['🎓 Mahasiswa', 'bg-teal-50 text-teal-700'],
    'konselor'  => ['🤝 Konselor Sebaya', 'bg-violet-50 text-violet-700'],
    'admin'     => ['🛡️ Admin', 'bg-slate-100 text-slate-700'],
  ][$user->role] ?? ['🎓 Mahasiswa', 'bg-teal-50 text-teal-700'];

  $input = 'mt-1 w-full rounded-xl border-slate-200 bg-slate-50 text-sm focus:bg-white focus:border-teal-400 focus:ring-teal-400';
  $konselor = $user->role === 'konselor';
@endphp

<div class="max-w-2xl">
  {{-- Header profil --}}
  <div class="flex items-center gap-4 mb-6">
    <div class="w-16 h-16 rounded-full bg-gradient-to-br from-teal-400 to-violet-400 text-white text-2xl font-bold grid place-items-center shadow">
      {{ Str::upper(Str::substr($user->name, 0, 1)) }}
    </div>
    <div>
      <h1 class="text-xl font-bold text-slate-800">{{ $user->name }}</h1>
      <p class="text-sm text-slate-400">{{ $user->email }}</p>
      <div class="mt-1 flex flex-wrap items-center gap-2">
        <span class="inline-block rounded-full px-3 py-0.5 text-xs font-semibold {{ $badge[1] }}">{{ $badge[0] }}</span>
        @if ($konselor && $user->specialization)
          <span class="inline-block rounded-full px-3 py-0.5 text-xs font-semibold bg-amber-50 text-amber-700">{{ $user->specialization }}</span>
        @endif
      </div>
    </div>
  </div>

  <div class="space-y-4">
    {{-- Informasi akun --}}
    <form method="POST" action="{{ route('profile.update') }}" class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 space-y-3">
      @csrf @method('PATCH')
      <h2 class="font-semibold text-slate-800">Informasi akun</h2>
      <div>
        <label class="text-sm font-medium text-slate-600">Nama</label>
        <input name="name" value="{{ old('name', $user->name) }}" required class="{{ $input }}">
        @error('name')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
      </div>
      <div>
        <label class="text-sm font-medium text-slate-600">Email</label>
        <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="{{ $input }}">
        @error('email')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
      </div>

      {{-- Khusus konselor --}}
      @if ($konselor)
        <div>
          <label class="text-sm font-medium text-slate-600">Bidang / spesialisasi</label>
          <input name="specialization" maxlength="100" value="{{ old('specialization', $user->specialization) }}"
                 placeholder="mis. Akademik &amp; Skripsi" class="{{ $input }}">
          <p class="text-xs text-slate-400 mt-1">Tampil di Panel Konselor dan profilmu.</p>
          @error('specialization')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
        </div>
      @endif

      <div class="flex items-center gap-3">
        <button class="bg-teal-600 hover:bg-teal-700 text-white rounded-xl px-4 py-2 text-sm font-medium">Simpan</button>
        @if (session('status') === 'profile-updated')
          <span class="text-sm text-teal-600">Tersimpan ✓</span>
        @endif
      </div>
    </form>

    {{-- Ganti password --}}
    <form method="POST" action="{{ route('password.update') }}" class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 space-y-3">
      @csrf @method('PUT')
      <h2 class="font-semibold text-slate-800">Ganti password</h2>
      <div>
        <input type="password" name="current_password" placeholder="Password saat ini" class="{{ $input }}">
        @if ($errors->updatePassword->has('current_password'))
          <p class="text-xs text-rose-600 mt-1">{{ $errors->updatePassword->first('current_password') }}</p>
        @endif
      </div>
      <div>
        <input type="password" name="password" placeholder="Password baru" class="{{ $input }}">
        @if ($errors->updatePassword->has('password'))
          <p class="text-xs text-rose-600 mt-1">{{ $errors->updatePassword->first('password') }}</p>
        @endif
      </div>
      <input type="password" name="password_confirmation" placeholder="Ulangi password baru" class="{{ $input }}">
      <div class="flex items-center gap-3">
        <button class="bg-rose-500 hover:bg-rose-600 text-white rounded-xl px-4 py-2 text-sm font-medium">Ganti password</button>
        @if (session('status') === 'password-updated')
          <span class="text-sm text-teal-600">Tersimpan ✓</span>
        @endif
      </div>
    </form>
  </div>
</div>
@endsection