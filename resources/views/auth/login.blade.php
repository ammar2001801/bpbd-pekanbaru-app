<x-guest-layout>
    <div class="w-full max-w-4xl">

        <!-- Flash Notice (misal jika diarahkan dari rute tertutup) -->
        @if (session('status'))
            <div class="mb-5 p-3.5 rounded-2xl bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 text-xs font-semibold flex items-center gap-2.5 shadow-xs">
                <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-5 p-3.5 rounded-2xl bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-300 text-xs font-semibold flex items-center gap-2.5 shadow-xs">
                <svg class="w-4 h-4 text-rose-600 dark:text-rose-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- DEDICATED SPLIT AUTH CARD (DESKTOP) / COMPACT STACK (MOBILE) -->
        <div class="bg-white dark:bg-slate-900 rounded-3xl shadow-2xl border border-slate-200/90 dark:border-slate-800 overflow-hidden grid grid-cols-1 lg:grid-cols-12">

            <!-- LEFT PANEL: OFFICIAL COMMAND CENTER IDENTITY -->
            <div class="lg:col-span-5 bg-gradient-to-br from-slate-950 via-blue-950 to-slate-900 text-white p-6 sm:p-8 flex flex-col justify-between relative overflow-hidden">
                <!-- Decorative Glow -->
                <div class="absolute -right-14 -bottom-14 w-56 h-56 bg-orange-500/15 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute -left-10 -top-10 w-40 h-40 bg-blue-500/15 rounded-full blur-2xl pointer-events-none"></div>

                <div class="relative z-10">
                    <!-- Restricted Access Badge -->
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-orange-500/15 text-orange-300 border border-orange-500/30 text-[10px] font-extrabold uppercase tracking-wider mb-5">
                        <svg class="w-3.5 h-3.5 text-orange-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        <span>Gerbang Otorisasi Internal</span>
                    </div>

                    <!-- Crest & Agency Identity -->
                    <div class="flex lg:flex-col items-center lg:items-start gap-4 lg:gap-4">
                        <img src="{{ asset('images/logo-bpbd.png') }}" alt="Logo BPBD Kota Pekanbaru" class="w-14 h-14 lg:w-16 lg:h-16 rounded-full object-contain ring-2 ring-orange-500/40 shadow-lg shrink-0">
                        <div>
                            <div class="text-[10px] font-extrabold text-orange-400 uppercase tracking-widest">
                                Pemerintah Kota Pekanbaru
                            </div>
                            <h1 class="text-xl lg:text-2xl font-black text-white tracking-tight leading-tight mt-0.5">
                                BPBD KOTA PEKANBARU
                            </h1>
                            <p class="text-[11px] lg:text-xs text-slate-300 font-medium mt-1 leading-relaxed">
                                Portal Satu Data Bencana &amp; Geoportal PUSDALOPS-PB
                            </p>
                        </div>
                    </div>

                    <!-- Official Governance Points (Desktop) -->
                    <div class="hidden lg:block mt-8 pt-6 border-t border-white/10 space-y-3.5 text-xs text-slate-300">
                        <div class="flex items-start gap-3">
                            <div class="w-7 h-7 rounded-lg bg-orange-500/15 border border-orange-500/30 text-orange-400 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            </div>
                            <div>
                                <div class="font-bold text-white">Hak Akses Berjenjang (RBAC)</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">Terpisah khusus untuk Admin IT, Petugas TRC, dan Pimpinan BPBD.</div>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-7 h-7 rounded-lg bg-blue-500/15 border border-blue-500/30 text-blue-300 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                            </div>
                            <div>
                                <div class="font-bold text-white">Geoportal &amp; Standar DIBI BNPB</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">Pemetaan koordinat WGS84, rekapitulasi, dan cetak dokumen resmi.</div>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-7 h-7 rounded-lg bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4"/></svg>
                            </div>
                            <div>
                                <div class="font-bold text-white">Proteksi Akun &amp; Sesi Aman</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">Pembatasan percobaan login otomatis &amp; validasi status akun aktif.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bottom Emergency Info on Desktop -->
                <div class="hidden lg:block relative z-10 mt-8 pt-4 border-t border-white/10 text-[11px] text-slate-400">
                    <div>Call Center Darurat Bencana: <strong class="text-orange-400">112</strong> / <strong class="text-white">0811-7604-800</strong></div>
                    <div class="mt-0.5 text-slate-500">Jl. Mustafa Sari No. 1, Kec. Bukit Raya, Kota Pekanbaru</div>
                </div>
            </div>

            <!-- RIGHT PANEL: DEDICATED CREDENTIAL LOGIN FORM -->
            <div class="lg:col-span-7 p-6 sm:p-8 lg:p-10 relative flex flex-col justify-center" x-data="{ showPassword: false }">
                <div class="hidden lg:block absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-orange-500 via-amber-500 to-blue-900"></div>

                <div class="mb-6">
                    <span class="inline-block text-[10px] font-extrabold uppercase tracking-widest text-orange-600 dark:text-orange-400 mb-1">
                        Otentikasi Personel Dinas
                    </span>
                    <h2 class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white tracking-tight">
                        Masuk ke Sistem Pusdalops-PB
                    </h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 leading-relaxed">
                        Silakan masukkan alamat email dinas dan kata sandi resmi yang telah ditetapkan oleh Administrator IT BPBD Kota Pekanbaru.
                    </p>
                </div>

                <form method="POST" action="{{ route('login') }}" class="space-y-4" id="loginForm" autocomplete="on">
                    @csrf

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5 flex items-center justify-between">
                            <span>Alamat Email Dinas <span class="text-rose-500 font-bold">*</span></span>
                            <span class="text-[10px] text-slate-400 dark:text-slate-500 font-semibold normal-case">Wajib diisi</span>
                        </label>
                        <div class="relative">
                            <input id="email"
                                   type="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   required
                                   autofocus
                                   autocomplete="username"
                                   oninvalid="this.setCustomValidity('Alamat email dinas harap diisi')"
                                   oninput="this.setCustomValidity('')"
                                   placeholder="nama@bpbd.pekanbaru.go.id"
                                   class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-950 text-slate-900 dark:text-slate-100 text-sm focus:bg-white dark:focus:bg-slate-950 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all placeholder:text-slate-400 dark:placeholder:text-slate-500" />
                            <svg class="w-4 h-4 text-slate-400 dark:text-slate-500 absolute left-3.5 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                    </div>

                    <!-- Password with Show/Hide Toggle -->
                    <div>
                        <label for="password" class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5 flex items-center justify-between">
                            <span>Kata Sandi <span class="text-rose-500 font-bold">*</span></span>
                            <span class="text-[10px] text-slate-400 dark:text-slate-500 font-semibold normal-case">Bersifat rahasia</span>
                        </label>
                        <div class="relative">
                            <input id="password"
                                   :type="showPassword ? 'text' : 'password'"
                                   name="password"
                                   required
                                   autocomplete="current-password"
                                   oninvalid="this.setCustomValidity('Kata sandi akun harap diisi')"
                                   oninput="this.setCustomValidity('')"
                                   placeholder="Masukkan kata sandi akun Anda"
                                   class="w-full pl-10 pr-11 py-3 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-950 text-slate-900 dark:text-slate-100 text-sm focus:bg-white dark:focus:bg-slate-950 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all placeholder:text-slate-400 dark:placeholder:text-slate-500" />
                            <svg class="w-4 h-4 text-slate-400 dark:text-slate-500 absolute left-3.5 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            <button type="button"
                                    @click="showPassword = !showPassword"
                                    class="absolute right-3 top-2.5 p-1 rounded-lg text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 transition-colors cursor-pointer"
                                    :title="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                    aria-label="Tampilkan atau sembunyikan kata sandi">
                                <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="showPassword" x-cloak class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between pt-1">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer">
                            <input id="remember_me" type="checkbox" class="w-4 h-4 rounded border-slate-300 dark:border-slate-700 text-orange-600 focus:ring-orange-500 bg-white dark:bg-slate-950" name="remember">
                            <span class="ms-2 text-xs font-medium text-slate-600 dark:text-slate-300">Ingat sesi di perangkat ini</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-2">
                        <button type="submit"
                                class="w-full py-3.5 px-4 rounded-xl bg-gradient-to-r from-orange-500 via-amber-500 to-orange-600 hover:from-orange-600 hover:via-amber-600 hover:to-orange-700 text-white font-bold text-xs sm:text-sm uppercase tracking-wider shadow-lg shadow-orange-500/25 hover:shadow-orange-500/40 hover:-translate-y-0.5 active:translate-y-0 border border-orange-400/40 transition-all duration-200 flex items-center justify-center gap-2 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                            <span>Masuk ke Portal Pusdalops</span>
                        </button>
                    </div>
                </form>

                <!-- Institutional Security Notice (No Public Demo Access) -->
                <div class="mt-6 pt-5 border-t border-slate-200/80 dark:border-slate-800">
                    <div class="rounded-2xl bg-slate-50 dark:bg-slate-950/80 border border-slate-200/80 dark:border-slate-800 p-3.5 flex items-start gap-3">
                        <div class="w-8 h-8 rounded-xl bg-blue-950/10 dark:bg-orange-500/15 text-blue-900 dark:text-orange-400 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div class="text-[11px] text-slate-600 dark:text-slate-400 leading-relaxed">
                            <div class="font-bold text-slate-800 dark:text-slate-200 uppercase tracking-wider text-[10px] mb-0.5">Akses Khusus Personel Berwenang</div>
                            Pendaftaran akun publik dinonaktifkan demi keamanan data dinas. Apabila membutuhkan pembuatan akun baru atau pengaturan ulang kata sandi, silakan hubungi <strong class="text-slate-800 dark:text-slate-200">Administrator IT Pusdalops-PB BPBD Kota Pekanbaru</strong>.
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Mobile Emergency Hotline Footer Note -->
        <div class="lg:hidden mt-5 text-center text-xs text-slate-500 dark:text-slate-400">
            Call Center Darurat Bencana: <strong class="text-orange-600 dark:text-orange-400">112</strong> / <strong class="text-slate-800 dark:text-white">0811-7604-800</strong>
        </div>

    </div>
</x-guest-layout>
