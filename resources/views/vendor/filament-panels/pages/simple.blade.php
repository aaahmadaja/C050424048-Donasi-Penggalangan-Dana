<x-filament-panels::page.simple>
    <x-slot name="heading">
        <span class="
            text-2xl font-extrabold tracking-tight
            text-gray-900
            drop-shadow-sm
        ">
            Sistem Donasi & Penggalangan Dana
        </span>
    </x-slot>

    <x-slot name="subheading">
        <span class="
            text-gray-500
            text-sm
            leading-relaxed
        ">
            Silakan login sesuai dengan role Anda
        </span>
    </x-slot>

    <!-- =========================
         BACKGROUND WRAPPER
         ========================= -->
    <div class="relative flex justify-center mb-6 overflow-hidden">

        <!-- ===== GLOBAL GRADIENT BASE ===== -->
        <div class="absolute inset-0 -z-50
            bg-gradient-to-br
            from-indigo-200/70
            via-sky-200/60
            to-purple-200/70
            rounded-[3rem]
            blur-3xl
            opacity-80">
        </div>

        <!-- ===== AURORA EFFECT ===== -->
        <div class="absolute inset-0 -z-40
            bg-[conic-gradient(at_top_left,rgba(99,102,241,0.25),rgba(56,189,248,0.25),rgba(168,85,247,0.25),rgba(99,102,241,0.25))]
            animate-[spin_20s_linear_infinite]
            opacity-40 blur-2xl">
        </div>

        <!-- ===== RADIAL LIGHT ===== -->
        <div class="absolute inset-0 -z-30
            bg-[radial-gradient(circle_at_top,rgba(255,255,255,0.85),transparent_60%)]
            rounded-[3rem]">
        </div>

        <!-- ===== GRID OVERLAY ===== -->
        <div class="absolute inset-0 -z-20
            bg-[linear-gradient(rgba(0,0,0,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(0,0,0,0.03)_1px,transparent_1px)]
            bg-[size:40px_40px]
            opacity-30">
        </div>

        <!-- ===== NOISE TEXTURE ===== -->
        <div class="absolute inset-0 -z-10
            bg-[url('data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22100%22 height=%22100%22%3E%3Cfilter id=%22n%22%3E%3CfeTurbulence type=%22fractalNoise%22 baseFrequency=%220.8%22 numOctaves=%224%22/%3E%3C/filter%3E%3Crect width=%22100%22 height=%22100%22 filter=%22url(%23n)%22 opacity=%220.15%22/%3E%3C/svg%3E')]
            opacity-40">
        </div>

        <!-- =========================
             GLASS CARD
             ========================= -->
        <div class="
            relative
            bg-white/65 backdrop-blur-2xl
            rounded-3xl
            shadow-[0_30px_80px_-25px_rgba(0,0,0,0.35)]
            border border-white/40
            p-6 w-full max-w-md
            transition-all duration-500 ease-out
            hover:shadow-[0_45px_120px_-30px_rgba(0,0,0,0.45)]
        ">

            <!-- ===== TOP GLOW BAR ===== -->
            <div class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2
                w-28 h-1.5 rounded-full
                bg-gradient-to-r from-indigo-400 via-sky-400 to-purple-400
                opacity-90 blur-[1px]">
            </div>

            <!-- ===== FLOATING ORBS ===== -->
            <div class="absolute -top-10 -left-10 w-32 h-32
                bg-indigo-300/40 rounded-full blur-3xl opacity-60">
            </div>

            <div class="absolute -bottom-12 -right-12 w-40 h-40
                bg-purple-300/40 rounded-full blur-3xl opacity-60">
            </div>

            <!-- ===== INNER SHADOW LAYER ===== -->
            <div class="absolute inset-0 rounded-3xl
                shadow-[inset_0_1px_0_rgba(255,255,255,0.6)]
                pointer-events-none">
            </div>

            <!-- ===== DIVIDER ===== -->
            <div class="flex items-center gap-3 mb-6">
                <div class="flex-1 h-px
                    bg-gradient-to-r from-transparent via-gray-300 to-transparent">
                </div>

                <span class="text-xs text-gray-400 uppercase tracking-widest">
                </span>

                <div class="flex-1 h-px
                    bg-gradient-to-r from-transparent via-gray-300 to-transparent">
                </div>
            </div>

        </div>
    </div>

    {{ $this->content }} <!-- tombol sign in -->

    <!-- =========================
         FOOTER
         ========================= -->
    <div class="
        mt-6 text-center text-xs text-gray-400
        tracking-wide
    ">
        © {{ date('Y') }} Sistem Donasi dan Penggalangan Dana
    </div>
</x-filament-panels::page.simple>
