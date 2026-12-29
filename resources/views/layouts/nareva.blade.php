<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Nareva') · Nareva</title>
  <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700" rel="stylesheet">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <style>body{font-family:'Plus Jakarta Sans',sans-serif}</style>
</head>
<body class="bg-gradient-to-br from-teal-50 via-white to-violet-50 min-h-screen text-slate-700">
@php
  $role = auth()->user()->role;
  if ($role === 'admin') {
      $items = [['admin.index', 'Panel Admin', '🛡️', 'admin.*']];
  } elseif ($role === 'konselor') {
      $items = [['counselor.index', 'Panel Konselor', '🧑‍⚕️', 'counselor.*']];
  } else {
      $items = [['dashboard', 'Dashboard', '🏠', 'dashboard'],
                ['chat', 'Chat Nareva', '💬', 'chat*'],
                ['appointments.index', 'Jadwal Konseling', '📅', 'appointments.*']];
  }
  $items[] = ['profile.edit', 'Profil', '👤', 'profile.*'];
@endphp
<div class="md:flex min-h-screen">
  <aside class="md:w-64 md:h-screen md:sticky md:top-0 bg-white/80 backdrop-blur border-b md:border-b-0 md:border-r border-slate-100 p-4 md:p-6 flex flex-col gap-4">
    <a href="/" class="flex items-center gap-2 text-xl font-bold text-teal-600">
      <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-teal-400 to-violet-400 text-white grid place-items-center">N</span> Nareva
    </a>
    <nav class="flex md:flex-col gap-1 overflow-x-auto">
      @foreach ($items as [$route, $label, $icon, $pattern])
        <a href="{{ route($route) }}"
           class="px-3 py-2 rounded-xl text-sm font-medium whitespace-nowrap {{ request()->routeIs($pattern) ? 'bg-teal-50 text-teal-700' : 'hover:bg-slate-50' }}">
          {{ $icon }} {{ $label }}
        </a>
      @endforeach
    </nav>
    <div class="hidden md:block mt-auto space-y-3">
      <div class="text-xs bg-rose-50 text-rose-700 rounded-xl p-3">
        <b>Butuh bantuan segera?</b><br>Hubungi layanan darurat atau Kemenkes 119 ext. 8.
      </div>
      <div class="text-sm font-semibold">{{ auth()->user()->name }}</div>
      <form method="POST" action="{{ route('logout') }}">@csrf
        <button class="text-sm text-slate-500 hover:text-rose-600">Keluar →</button>
      </form>
    </div>
  </aside>

  <main class="flex-1 p-4 md:p-8 max-w-5xl">
    @if (session('status') && !in_array(session('status'), ['profile-updated', 'password-updated']))
      <div class="mb-4 rounded-xl bg-teal-50 text-teal-700 px-4 py-3 text-sm">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
      <div class="mb-4 rounded-xl bg-rose-50 text-rose-700 px-4 py-3 text-sm">{{ $errors->first() }}</div>
    @endif
    @yield('content')
  </main>
</div>
</body>
</html>