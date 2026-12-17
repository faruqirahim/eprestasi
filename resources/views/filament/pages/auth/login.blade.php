<div class="ep-auth-wrapper">
<style>
    .ep-auth-wrapper {
        display: flex;
        min-height: 100vh;
        width: 100%;
        background-color: #f1f5f9;
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }
    .ep-hero-side {
        position: relative;
        display: none;
        flex: 1 1 0%;
        flex-direction: column;
        justify-content: space-between;
        overflow: hidden;
        background: linear-gradient(135deg, #040812 0%, #0a1931 45%, #0d264f 85%, #08152b 100%);
        padding: 3.5rem;
        color: #ffffff;
    }
    @media (min-width: 1024px) {
        .ep-hero-side {
            display: flex;
            width: 58%;
        }
    }
    .ep-form-side {
        display: flex;
        flex: 1 1 0%;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 2.5rem 1.5rem;
        background-color: #f8fafc;
        min-height: 100vh;
    }
    .ep-login-card {
        width: 100%;
        max-width: 28rem;
        border-radius: 1.5rem;
        background-color: #ffffff;
        padding: 2.5rem;
        box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.15), 0 0 0 1px rgba(226, 232, 240, 0.9);
    }
    .ep-glass-card {
        border-radius: 1rem;
        border: 1px solid rgba(255, 255, 255, 0.12);
        background: rgba(255, 255, 255, 0.05);
        padding: 1.25rem;
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        transition: all 0.3s ease;
    }
    .ep-glass-card:hover {
        background: rgba(255, 255, 255, 0.09);
        border-color: rgba(96, 165, 250, 0.4);
        transform: translateY(-2px);
    }
    .ep-badge-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        border-radius: 9999px;
        border: 1px solid rgba(59, 130, 246, 0.35);
        background: rgba(10, 25, 55, 0.75);
        padding: 0.35rem 0.9rem;
        font-size: 0.75rem;
        font-weight: 600;
        color: #93c5fd;
        backdrop-filter: blur(8px);
    }
    .ep-glow-1 {
        position: absolute;
        top: -6rem;
        left: -6rem;
        width: 26rem;
        height: 26rem;
        border-radius: 9999px;
        background: radial-gradient(circle, rgba(37, 99, 235, 0.35) 0%, rgba(37, 99, 235, 0) 70%);
        pointer-events: none;
    }
    .ep-glow-2 {
        position: absolute;
        bottom: -6rem;
        right: -6rem;
        width: 26rem;
        height: 26rem;
        border-radius: 9999px;
        background: radial-gradient(circle, rgba(99, 102, 241, 0.3) 0%, rgba(99, 102, 241, 0) 70%);
        pointer-events: none;
    }
    .ep-title-gradient {
        background: linear-gradient(to right, #93c5fd, #ffffff, #67e8f9);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .ep-pulse-dot {
        width: 0.5rem;
        height: 0.5rem;
        border-radius: 9999px;
        background-color: #34d399;
        box-shadow: 0 0 10px #34d399;
        display: inline-block;
    }
</style>

{{-- Left Side: Hero & Branding Banner --}}
    <div class="ep-hero-side">
        {{-- Glow effects --}}
        <div class="ep-glow-1"></div>
        <div class="ep-glow-2"></div>

        {{-- Top Bar: Header Logo & Official Badge --}}
        <div style="position: relative; z-index: 10; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 0.85rem;">
                <div style="display: flex; height: 3.5rem; width: 3.5rem; align-items: center; justify-content: center; border-radius: 1rem; background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(8px); box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.3); border: 1px solid rgba(255, 255, 255, 0.25); padding: 0.3rem;">
                    <img src="{{ asset('img/jatanegara.png') }}" alt="Jata Negara Malaysia" style="height: 100%; width: 100%; object-fit: contain; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));">
                </div>
                <div>
                    <h2 style="font-size: 1.25rem; font-weight: 800; letter-spacing: -0.025em; color: #ffffff; margin: 0; line-height: 1.2;">JKN PERLIS</h2>
                    <p style="font-size: 0.75rem; font-weight: 500; color: #94a3b8; margin: 2px 0 0 0;">Unit Sumber Manusia & HRMIS</p>
                </div>
            </div>

            <div class="ep-badge-pill">
                <span class="ep-pulse-dot"></span>
                <span>Portal Rasmi Sektor Awam</span>
            </div>
        </div>

        {{-- Middle: Main Title, Description & Feature Highlights --}}
        <div style="position: relative; z-index: 10; margin-top: auto; margin-bottom: auto; padding: 2rem 0;">
            <div style="max-width: 36rem;">
                <span style="display: inline-block; border-radius: 0.5rem; background: rgba(59, 130, 246, 0.15); border: 1px solid rgba(59, 130, 246, 0.3); padding: 0.25rem 0.75rem; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #60a5fa; margin-bottom: 1rem;">
                    Sistem Generasi Baharu 2.0
                </span>
                <h1 style="font-size: 3rem; font-weight: 900; letter-spacing: -0.03em; line-height: 1.15; color: #ffffff; margin: 0 0 1rem 0;">
                    Sistem Pengurusan <span class="ep-title-gradient">e-Prestasi</span>
                </h1>
                <p style="font-size: 1rem; color: #cbd5e1; line-height: 1.6; margin: 0 0 2rem 0;">
                    Platform pengurusan bersepadu bagi Laporan Nilaian Prestasi Tahunan (LNPT), saringan automatik kelayakan Anugerah Perkhidmatan Cemerlang (APC), dan persidangan Panel Pembangunan Sumber Manusia (PPSM).
                </p>
            </div>

            {{-- 3 Feature Cards --}}
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; max-width: 44rem;">
                <div class="ep-glass-card">
                    <div style="display: flex; height: 2.5rem; width: 2.5rem; align-items: center; justify-content: center; border-radius: 0.75rem; background: rgba(59, 130, 246, 0.2); color: #60a5fa; margin-bottom: 0.75rem;">
                        <svg style="height: 1.25rem; width: 1.25rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h4 style="font-size: 0.875rem; font-weight: 700; color: #ffffff; margin: 0 0 0.25rem 0;">Saringan Pantas APC</h4>
                    <p style="font-size: 0.75rem; color: #94a3b8; margin: 0; line-height: 1.4;">Validasi 6 syarat kelayakan APC secara automatik dan tepat.</p>
                </div>

                <div class="ep-glass-card">
                    <div style="display: flex; height: 2.5rem; width: 2.5rem; align-items: center; justify-content: center; border-radius: 0.75rem; background: rgba(99, 102, 241, 0.2); color: #818cf8; margin-bottom: 0.75rem;">
                        <svg style="height: 1.25rem; width: 1.25rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <h4 style="font-size: 0.875rem; font-weight: 700; color: #ffffff; margin: 0 0 0.25rem 0;">Analitik PPSM</h4>
                    <p style="font-size: 0.75rem; color: #94a3b8; margin: 0; line-height: 1.4;">Pantau taburan skor dan peruntukan kuota mengikut agensi.</p>
                </div>

                <div class="ep-glass-card">
                    <div style="display: flex; height: 2.5rem; width: 2.5rem; align-items: center; justify-content: center; border-radius: 0.75rem; background: rgba(6, 182, 212, 0.2); color: #22d3ee; margin-bottom: 0.75rem;">
                        <svg style="height: 1.25rem; width: 1.25rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h4 style="font-size: 0.875rem; font-weight: 700; color: #ffffff; margin: 0 0 0.25rem 0;">Surat Rasmi PDF</h4>
                    <p style="font-size: 0.75rem; color: #94a3b8; margin: 0; line-height: 1.4;">Surat Pergerakan Gaji dijana terus dalam format PDF.</p>
                </div>
            </div>
        </div>

        {{-- Bottom Footer on Left --}}
        <div style="position: relative; z-index: 10; display: flex; align-items: center; justify-content: space-between; border-top: 1px solid rgba(255, 255, 255, 0.1); padding-top: 1rem; font-size: 0.75rem; color: #94a3b8;">
            <span>© {{ date('Y') }} Sistem e-Prestasi. Hak Cipta Terpelihara.</span>
            <span style="display: flex; align-items: center; gap: 0.4rem; color: #cbd5e1;">
                <svg style="height: 1rem; width: 1rem; color: #34d399;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                Penyulitan Selamat 256-Bit SSL
            </span>
        </div>
    </div>

    {{-- Right Side: Modern Elevated Login Card --}}
    <div class="ep-form-side">
        {{-- Mobile Branding Header (visible only on mobile) --}}
        <div class="lg:hidden" style="margin-bottom: 1.5rem; text-align: center;">
            <div style="display: inline-flex; height: 3.75rem; width: 3.75rem; align-items: center; justify-content: center; border-radius: 1rem; background: #ffffff; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08); border: 1px solid #e2e8f0; padding: 0.35rem;">
                <img src="{{ asset('img/jatanegara.png') }}" alt="Jata Negara Malaysia" style="height: 100%; width: 100%; object-fit: contain;">
            </div>
            <h2 style="font-size: 1.5rem; font-weight: 800; color: #0f172a; margin: 0.5rem 0 0.15rem 0;">e-Prestasi</h2>
            <p style="font-size: 0.8rem; color: #64748b; margin: 0;">Portal Rasmi LNPT & APC Sektor Awam</p>
        </div>

        {{-- Main Card --}}
        <div class="ep-login-card">
            <div style="margin-bottom: 2rem;">
                <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                    <div style="height: 0.5rem; width: 0.5rem; border-radius: 9999px; background-color: #2563eb;"></div>
                    <span style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #2563eb;">Akses Masuk Pengguna</span>
                </div>
                <h3 style="font-size: 1.625rem; font-weight: 800; color: #0f172a; letter-spacing: -0.025em; margin: 0 0 0.35rem 0;">
                    Log Masuk ke Akaun Anda
                </h3>
                <p style="font-size: 0.875rem; color: #64748b; margin: 0; line-height: 1.4;">
                    Masukkan katanama atau alamat emel rasmi untuk memulakan sesi.
                </p>
            </div>

            {{-- Filament Livewire Form --}}
            <x-filament-panels::form id="form" wire:submit="authenticate">
                @csrf
                {{ $this->form }}

                <div style="margin-top: 1.5rem;">
                    <x-filament-panels::form.actions
                        :actions="$this->getCachedFormActions()"
                        :full-width="true"
                    />
                </div>
            </x-filament-panels::form>

            {{-- Help Notice --}}
            <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #f1f5f9; text-align: center;">
                <p style="font-size: 0.75rem; color: #64748b; margin: 0; line-height: 1.5;">
                    Perlukan bantuan capaian atau penetapan semula kata laluan? Sila hubungi urus setia pentadbir sistem di agensi anda.
                </p>
            </div>
        </div>

        {{-- Mobile Copyright Footer --}}
        <div class="lg:hidden" style="margin-top: 1.5rem; text-align: center; font-size: 0.75rem; color: #94a3b8;">
            © {{ date('Y') }} Kerajaan Malaysia. Hak Cipta Terpelihara.
        </div>
    </div>
</div>
