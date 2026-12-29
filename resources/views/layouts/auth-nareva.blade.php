<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title') · Nareva</title>
  <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <style>body{font-family:'Plus Jakarta Sans',sans-serif}</style>
</head>
<body class="min-h-screen bg-gradient-to-br from-teal-100 via-white to-violet-100 flex flex-col items-center justify-center px-4 py-8 text-slate-700">
  <a href="/" class="flex items-center gap-2 text-3xl font-extrabold text-teal-600 mb-6">
    <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-teal-400 to-violet-400 text-white grid place-items-center text-xl">N</span> Nareva
  </a>
  <div class="w-full sm:max-w-md bg-white/90 shadow-xl rounded-3xl px-8 py-8">
    @if (session('status'))
      <div class="mb-4 rounded-xl bg-teal-50 text-teal-700 px-4 py-3 text-sm">{{ session('status') }}</div>
    @endif
    @yield('content')
  </div>
</body>
</html>