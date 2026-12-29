<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Nareva · Konseling Sebaya</title>
  <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <style>body{font-family:'Plus Jakarta Sans',sans-serif}</style>
</head>
<body class="bg-gradient-to-br from-teal-50 via-white to-violet-50 text-slate-700 antialiased">

  {{-- HEADER --}}
  <header class="sticky top-0 z-30 backdrop-blur-md bg-white/70 border-b border-white/60">
    <div class="max-w-6xl mx-auto flex items-center justify-between px-6 py-3">
      <a href="/" class="flex items-center gap-2 text-xl font-extrabold tracking-tight text-teal-600">
        <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-teal-400 to-violet-400 text-white grid place-items-center shadow-md shadow-teal-400/30">N</span>
        Nareva
      </a>
      <div class="flex items-center gap-2 text-sm font-semibold">
        @auth
          <a href="{{ route('dashboard') }}" class="bg-gradient-to-r from-teal-500 to-violet-500 text-white rounded-xl px-5 py-2.5 shadow-sm hover:shadow-md transition">Dashboard</a>
        @else
          <a href="{{ route('login') }}" class="px-4 py-2.5 rounded-xl text-slate-600 hover:bg-white/80 transition">Masuk</a>
          <a href="{{ route('register') }}" class="bg-gradient-to-r from-teal-500 to-violet-500 text-white rounded-xl px-5 py-2.5 shadow-sm hover:shadow-md transition">Daftar</a>
        @endauth
      </div>
    </div>
  </header>

  {{-- HERO --}}
  <section class="max-w-6xl mx-auto px-6 py-16 md:py-20 grid md:grid-cols-2 gap-12 items-center">
    <div class="fade-up text-center md:text-left">
      <span class="inline-flex items-center gap-2 rounded-full bg-white/80 ring-1 ring-teal-100 px-4 py-1.5 text-xs font-semibold text-teal-700 shadow-sm">
        <span class="w-2 h-2 rounded-full bg-teal-500"></span> NAREVA
      </span>
      <h1 class="mt-5 text-4xl md:text-5xl font-extrabold leading-[1.1] tracking-tight text-slate-800">
        Ruang aman untuk
        <span class="bg-gradient-to-r from-teal-500 to-violet-500 bg-clip-text text-transparent">bercerita</span>,
        tanpa dihakimi.
      </h1>
      <p class="mt-5 text-lg text-slate-500 leading-relaxed max-w-xl mx-auto md:mx-0">
        Nareva menemanimu lewat chat dengan asisten AI yang empatik, dan menghubungkanmu dengan konselor sebaya saat kamu butuh.
      </p>
      <a href="{{ route('register') }}" class="inline-block mt-8 bg-gradient-to-r from-teal-500 to-violet-500 text-white font-bold rounded-2xl px-8 py-3.5 shadow-lg shadow-teal-500/25 hover:shadow-xl hover:-translate-y-0.5 transition">
        Mulai Cerita
      </a>
    </div>

    {{-- preview chat (ilustrasi) --}}
    <div class="fade-up" style="animation-delay:.15s">
      <div class="rounded-3xl bg-white/90 ring-1 ring-slate-100 shadow-xl shadow-violet-300/20 overflow-hidden max-w-md mx-auto">
        <div class="flex items-center gap-3 px-5 py-4 bg-gradient-to-r from-teal-500 to-violet-500 text-white">
          <span class="w-10 h-10 rounded-full bg-white/20 grid place-items-center font-bold">N</span>
          <div>
            <div class="font-bold leading-tight">Nareva</div>
            <div class="text-xs text-teal-50">● online</div>
          </div>
        </div>
        <div class="p-5 space-y-3 text-sm">
          <div class="flex"><div class="px-4 py-2.5 rounded-2xl rounded-bl-sm bg-slate-100 max-w-[85%]">Halo, aku Nareva 💛 Ceritain aja apa yang lagi kamu rasain, aku dengerin.</div></div>
          <div class="flex justify-end"><div class="px-4 py-2.5 rounded-2xl rounded-br-sm bg-teal-600 text-white max-w-[85%]">Akhir-akhir ini aku capek banget sama semuanya…</div></div>
          <div class="flex"><div class="px-4 py-2.5 rounded-2xl rounded-bl-sm bg-slate-100 max-w-[85%]">Makasih udah mau cerita. Capeknya terasa banget ya. Mau cerita pelan-pelan?</div></div>
        </div>
        <div class="px-5 pb-3 text-[10px] text-center text-slate-300">Contoh tampilan percakapan</div>
      </div>
    </div>
  </section>

  {{-- FITUR --}}
  <section class="max-w-6xl mx-auto px-6 pb-20">
    <h2 class="text-2xl md:text-3xl font-extrabold tracking-tight text-center text-slate-800 mb-10">Teman Cerita yang Selalu Ada</h2>
    <div class="grid md:grid-cols-3 gap-5">
      @foreach ([
        ['💬','Chat 24/7','Curhat kapan saja dengan Nareva.','bg-teal-50'],
        ['🤝','Konselor Sebaya','Dihubungkan ke teman sebaya terlatih.','bg-violet-50'],
        ['📈','Mood Tracker','Pantau perasaanmu dari hari ke hari.','bg-amber-50'],
      ] as [$i,$t,$d,$bg])
        <div class="bg-white/90 rounded-3xl p-6 shadow-sm ring-1 ring-slate-100 hover:shadow-lg hover:-translate-y-1 transition duration-300">
          <div class="w-12 h-12 rounded-2xl {{ $bg }} grid place-items-center text-2xl">{{ $i }}</div>
          <div class="mt-4 text-lg font-bold text-slate-800">{{ $t }}</div>
          <p class="mt-1 text-slate-500">{{ $d }}</p>
        </div>
      @endforeach
    </div>
  </section>

  {{-- CARA KERJA --}}
  <section class="max-w-6xl mx-auto px-6 pb-20">
    <h2 class="text-2xl md:text-3xl font-extrabold tracking-tight text-center text-slate-800 mb-10">Bagaimana Nareva bekerja</h2>
    <div class="grid md:grid-cols-3 gap-5">
      @foreach ([['1','Daftar & masuk','Buat akun dengan nama samaran, gratis.'],['2','Cerita ke Nareva','Asisten AI mendengarkan dan menemanimu kapan saja.'],['3','Terhubung ke konselor','Kalau perlu, kamu dihubungkan ke konselor sebaya terlatih.']] as [$n,$t,$d])
        <div class="bg-white/90 rounded-3xl p-6 shadow-sm ring-1 ring-slate-100 hover:shadow-lg hover:-translate-y-1 transition duration-300">
          <div class="w-10 h-10 rounded-full bg-gradient-to-br from-teal-400 to-violet-400 text-white grid place-items-center font-extrabold mb-3">{{ $n }}</div>
          <div class="text-lg font-bold text-slate-800">{{ $t }}</div>
          <p class="mt-1 text-slate-500">{{ $d }}</p>
        </div>
      @endforeach
    </div>
  </section>

  {{-- DARURAT --}}
  <section class="max-w-3xl mx-auto px-6 pb-16">
    <div class="rounded-2xl bg-rose-50 ring-1 ring-rose-100 text-rose-700 p-6 text-center">
      <b>Sedang dalam keadaan darurat?</b><br>
      Hubungi layanan darurat atau Kemenkes 119 ext. 8. Nareva bukan pengganti psikolog atau psikiater.
    </div>
  </section>

  <footer class="text-center text-sm text-slate-400 pb-10">© {{ date('Y') }} Nareva · Konseling Sebaya</footer>
</body>
</html>