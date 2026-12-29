@extends('layouts.auth-nareva')
@section('title', 'Masuk')
@section('content')
<h1 class="text-2xl font-bold">Selamat datang kembali 👋</h1>
<p class="text-slate-500 text-sm mb-6">Masuk untuk melanjutkan ceritamu.</p>

<form method="POST" action="{{ route('login') }}" class="space-y-4">@csrf
  <div>
    <label class="text-sm font-medium">Email</label>
    <input type="email" name="email" value="{{ old('email') }}" required autofocus
           class="mt-1 w-full rounded-xl border-slate-200 focus:border-teal-500 focus:ring-teal-500">
    @error('email')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
  </div>
  <div>
    <label class="text-sm font-medium">Password</label>
    <input type="password" name="password" required
           class="mt-1 w-full rounded-xl border-slate-200 focus:border-teal-500 focus:ring-teal-500">
    @error('password')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
  </div>
  <div class="flex items-center justify-between text-sm">
    <label class="flex items-center gap-2"><input type="checkbox" name="remember" class="rounded border-slate-300 text-teal-600"> Ingat saya</label>
    @if (Route::has('password.request'))
      <a href="{{ route('password.request') }}" class="text-teal-600 hover:underline">Lupa password?</a>
    @endif
  </div>
  <button class="w-full bg-gradient-to-r from-teal-500 to-violet-500 text-white font-semibold rounded-xl py-3 shadow">Masuk</button>
</form>

<p class="text-sm text-center text-slate-500 mt-6">Belum punya akun?
  <a href="{{ route('register') }}" class="text-teal-600 font-semibold hover:underline">Daftar</a>
</p>
@endsection