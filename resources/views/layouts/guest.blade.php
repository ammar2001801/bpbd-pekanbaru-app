<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Gerbang Otorisasi Internal' }} - BPBD Kota Pekanbaru</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-bpbd.png') }}">

    <!-- Anti-FOUC Theme Initializer -->
    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="font-sans antialiased bg-slate-100 dark:bg-slate-950 min-h-screen w-full max-w-full overflow-x-hidden text-slate-800 dark:text-slate-100 flex flex-col justify-between selection:bg-orange-500 selection:text-white transition-colors duration-200"
      x-data="{
          darkMode: document.documentElement.classList.contains('dark'),
          toggleTheme() {
              this.darkMode = !this.darkMode;
              if (this.darkMode) {
                  document.documentElement.classList.add('dark');
                  localStorage.theme = 'dark';
              } else {
                  document.documentElement.classList.remove('dark');
                  localStorage.theme = 'light';
              }
          }
      }">

    <!-- Ambient Subtle Grid & Glow Decor -->
    <div class="fixed inset-0 z-0 opacity-[0.14] dark:opacity-20 pointer-events-none bg-[radial-gradient(#ea580c_1px,transparent_1px)] [background-size:20px_20px]"></div>
    <div class="fixed -top-32 -right-32 w-96 h-96 bg-orange-500/10 dark:bg-orange-600/15 rounded-full blur-3xl pointer-events-none z-0"></div>
    <div class="fixed -bottom-32 -left-32 w-96 h-96 bg-blue-900/10 dark:bg-blue-700/15 rounded-full blur-3xl pointer-events-none z-0"></div>

    <!-- Top Official Navigation Strip -->
    <header class="relative z-10 w-full bg-slate-950/95 backdrop-blur-md border-b border-slate-800 text-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-14 flex items-center justify-between gap-3">
            <a href="{{ route('welcome') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-300 hover:text-orange-400 transition-colors">
                <svg class="w-4 h-4 text-orange-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Kembali ke Portal Publik</span>
            </a>

            <div class="flex items-center gap-3">
                <span class="hidden sm:inline-flex items-center gap-1.5 text-[11px] font-semibold text-slate-400">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>PUSDALOPS-PB ONLINE 24/7</span>
                </span>

                <!-- Compact Theme Toggle -->
                <button type="button"
                        @click="toggleTheme()"
                        class="relative inline-flex items-center p-0.5 rounded-full bg-slate-900 border border-slate-700 shadow-inner cursor-pointer transition-all duration-300 hover:border-orange-400/50 focus:outline-hidden"
                        :title="darkMode ? 'Beralih ke Mode Terang' : 'Beralih ke Mode Gelap'"
                        aria-label="Ganti Tema Tampilan">
                    <span class="flex items-center justify-center p-1.5 rounded-full transition-all duration-300 select-none"
                          :class="!darkMode ? 'bg-amber-500 text-slate-950 shadow-sm' : 'text-slate-400 hover:text-slate-200'">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </span>
                    <span class="flex items-center justify-center p-1.5 rounded-full transition-all duration-300 select-none"
                          :class="darkMode ? 'bg-gradient-to-r from-orange-500 to-amber-500 text-slate-950 shadow-sm' : 'text-slate-400 hover:text-slate-200'">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                        </svg>
                    </span>
                </button>
            </div>
        </div>
    </header>

    <!-- Main Centered Content -->
    <main class="relative z-10 flex-1 flex flex-col justify-center items-center px-4 py-8 sm:px-6 lg:px-8">
        {{ $slot }}
    </main>

    <!-- Official Footer -->
    <footer class="relative z-10 py-4 px-4 text-center text-[11px] sm:text-xs text-slate-500 dark:text-slate-400 border-t border-slate-200/70 dark:border-slate-800/80 bg-white/60 dark:bg-slate-950/60 backdrop-blur-sm">
        &copy; {{ date('Y') }} BPBD Kota Pekanbaru &bull; Pusdalops Penanggulangan Bencana &bull; Standar DIBI BNPB
    </footer>
</body>
</html>
