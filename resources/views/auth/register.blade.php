@extends('layouts.auth-nareva')
@section('title', 'Daftar')
@section('content')
<h1 class="text-2xl font-bold">Buat akun Nareva 💛</h1>
<p class="text-slate-500 text-sm mb-6">Gratis, dan kamu bisa memakai nama samaran.</p>

<form method="POST" action="{{ route('register') }}" class="space-y-4">@csrf
  <div>
    <label class="text-sm font-medium">Nama</label>
    <input name="name" value="{{ old('name') }}" required autofocus
           class="mt-1 w-full rounded-xl border-slate-200 focus:border-teal-500 focus:ring-teal-500">
    @error('name')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
  </div>
  <div>
    <label class="text-sm font-medium">Email</label>
    <input type="email" name="email" value="{{ old('email') }}" required
           class="mt-1 w-full rounded-xl border-slate-200 focus:border-teal-500 focus:ring-teal-500">
    @error('email')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
  </div>
  <div>
    <label class="text-sm font-medium">Password</label>
    <input type="password" name="password" required
           class="mt-1 w-full rounded-xl border-slate-200 focus:border-teal-500 focus:ring-teal-500">
    @error('password')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
  </div>
  <div>
    <label class="text-sm font-medium">Ulangi password</label>
    <input type="password" name="password_confirmation" required
           class="mt-1 w-full rounded-xl border-slate-200 focus:border-teal-500 focus:ring-teal-500">
  </div>
  <button class="w-full bg-gradient-to-r from-teal-500 to-violet-500 text-white font-semibold rounded-xl py-3 shadow">Daftar</button>
</form>

<p class="text-sm text-center text-slate-500 mt-6">Sudah punya akun?
  <a href="{{ route('login') }}" class="text-teal-600 font-semibold hover:underline">Masuk</a>
</p>
@endsection