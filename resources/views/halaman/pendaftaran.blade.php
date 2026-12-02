@php
    $localeAktif = app()->getLocale();
    $seksiScrollspy = [
        ['id' => 'pengantar', 'label' => __('publik.pendaftaran.seksi_pengantar')],
        ['id' => 'manfaat', 'label' => __('publik.pendaftaran.seksi_manfaat')],
        ['id' => 'alur', 'label' => __('publik.pendaftaran.seksi_alur')],
        ['id' => 'faq', 'label' => __('publik.pendaftaran.seksi_faq')],
        ['id' => 'cta-ieee', 'label' => __('publik.pendaftaran.seksi_cta')],
    ];
@endphp

<x-tata-letak::publik
    :judul="__('publik.navigasi.pendaftaran') . ' — ' . __('publik.singkatan')"
    :seksi-scrollspy="$seksiScrollspy"
>
    {{-- Seksi 01: Hero Pengantar (Deep Navy / Gelap) --}}
    <section
        id="pengantar"
        data-scrollspy-id="pengantar"
        data-tema="gelap"
        class="border-b border-[var(--color-hairline-dark)] bg-[var(--color-midnight-blue)] text-[var(--color-paper-on-dark)]"
    >
        <div class="mx-auto max-w-7xl px-5 py-20 sm:px-8 lg:py-24 xl:pr-56">
            <p class="mb-5 font-mono text-xs tracking-[0.12em] uppercase text-[var(--color-golden-yellow)]">
                {{ __('publik.afiliasi') }}
            </p>
            <h1 class="judul-hero max-w-4xl text-[var(--color-paper-on-dark)]">
                {{ $localeAktif === 'id'
                    ? 'Bergabung Bersama Komunitas Teknik IEEE SB UNRI'
                    : 'Join the Engineering Community at IEEE SB UNRI' }}
            </h1>
            <p class="mt-6 max-w-[65ch] text-base leading-relaxed text-[var(--color-muted-on-dark)]">
                {{ $localeAktif === 'id'
                    ? 'Keanggotaan mahasiswa IEEE membuka akses ke lokakarya teknis, jejaring praktisi industri, serta publikasi ilmiah global sambil tetap berkolaborasi aktif di Fakultas Teknik Universitas Riau.'
                    : 'IEEE student membership opens access to technical workshops, industry networks, and global publications while collaborating directly at the Faculty of Engineering, Universitas Riau.' }}
            </p>
        </div>
    </section>

    {{-- Seksi 02: Mengapa Bergabung (Clean Editorial / Terang) --}}
    <section
        id="manfaat"
        data-scrollspy-id="manfaat"
        data-tema="terang"
        class="seksi-reveal border-b border-[var(--color-hairline-light)] bg-[var(--color-paper)]"
    >
        <div class="mx-auto max-w-7xl px-5 py-20 sm:px-8 lg:py-24 xl:pr-56">
            <x-kepala-seksi
                :judul="$localeAktif === 'id' ? 'Manfaat Keanggotaan Mahasiswa' : 'Student Membership Benefits'"
                :konteks="$localeAktif === 'id' ? 'Nilai tambah yang diperoleh mahasiswa ketika bergabung dengan IEEE.' : 'Key benefits available to IEEE student members.'"
                tema="terang"
                tata-letak="sejajar"
            />

            <div class="grid gap-10 md:grid-cols-2">
                @foreach ($daftarManfaat as $item)
                    <article class="border-t border-[var(--color-hairline-light)] pt-5">
                        <p class="font-mono text-xs text-[var(--color-muted-gold)]">{{ $item['nomor'] }}</p>
                        <h3 class="mt-2 font-display text-2xl text-[var(--color-deep-navy)]">{{ $item['judul'] }}</h3>
                        <p class="mt-2.5 text-sm leading-relaxed text-[var(--color-ink-muted)]">{{ $item['deskripsi'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Seksi 03: Alur Pendaftaran 01-04 (Deep Navy / Gelap) --}}
    <section
        id="alur"
        data-scrollspy-id="alur"
        data-tema="gelap"
        class="seksi-reveal border-b border-[var(--color-hairline-dark)] bg-[var(--color-deep-navy)] text-[var(--color-paper-on-dark)]"
    >
        <div class="mx-auto max-w-7xl px-5 py-20 sm:px-8 lg:py-24 xl:pr-56">
            <x-kepala-seksi
                :judul="$localeAktif === 'id' ? 'Empat Langkah Pendaftaran' : 'Four Steps to Register'"
                :konteks="$localeAktif === 'id' ? 'Alur pendaftaran akun resmi IEEE hingga konfirmasi ke sekretariat.' : 'Step-by-step registration from IEEE portal signup to branch confirmation.'"
                tema="gelap"
                tata-letak="tumpuk"
            />

            <div class="divide-y divide-[var(--color-hairline-dark)] border-y border-[var(--color-hairline-dark)]">
                @foreach ($daftarAlur as $langkah)
                    <div class="grid gap-4 py-6 sm:grid-cols-12 sm:items-baseline">
                        <span class="font-mono text-sm text-[var(--color-golden-yellow)] sm:col-span-2">
                            {{ $langkah['nomor'] }}
                        </span>
                        <h3 class="font-display text-2xl text-[var(--color-paper-on-dark)] sm:col-span-4">
                            {{ $langkah['judul'] }}
                        </h3>
                        <p class="text-sm leading-relaxed text-[var(--color-muted-on-dark)] sm:col-span-6">
                            {{ $langkah['deskripsi'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Seksi 04: FAQ Interaktif Alpine.js (Clean Editorial / Terang) --}}
    <section
        id="faq"
        data-scrollspy-id="faq"
        data-tema="terang"
        class="seksi-reveal border-b border-[var(--color-hairline-light)] bg-[var(--color-surface)]"
    >
        <div class="mx-auto max-w-7xl px-5 py-20 sm:px-8 lg:py-24 xl:pr-56">
            <x-kepala-seksi
                :judul="$localeAktif === 'id' ? 'Pertanyaan yang Sering Diajukan' : 'Frequently Asked Questions'"
                :konteks="$localeAktif === 'id' ? 'Informasi ringkas seputar syarat, biaya, dan keaktifan anggota.' : 'Quick answers on eligibility, fees, and member participation.'"
                tema="terang"
                tata-letak="sejajar"
            />

            <div
                x-data="{ aktif: 0 }"
                data-faq-accordion
                class="divide-y divide-[var(--color-hairline-light)] border-y border-[var(--color-hairline-light)]"
            >
                @foreach ($daftarFaq as $index => $faq)
                    <div>
                        <button
                            type="button"
                            @click="aktif = aktif === {{ $index }} ? null : {{ $index }}"
                            :aria-expanded="(aktif === {{ $index }}).toString()"
                            data-faq-tombol="{{ $index }}"
                            class="flex w-full items-center justify-between gap-6 py-5 text-left"
                        >
                            <span class="font-display text-2xl text-[var(--color-deep-navy)]">
                                {{ $faq['tanya'] }}
                            </span>
                            <span
                                class="font-mono text-sm text-[var(--color-muted-gold)]"
                                x-text="aktif === {{ $index }} ? '−' : '+'"
                            ></span>
                        </button>
                        <div
                            x-show="aktif === {{ $index }}"
                            x-transition
                            data-faq-jawaban="{{ $index }}"
                            class="pb-5 text-sm leading-relaxed text-[var(--color-ink-muted)] max-w-[65ch]"
                        >
                            {{ $faq['jawab'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Seksi 05: Blok CTA Resmi IEEE Pusat (Deep Navy / Gelap) --}}
    <section
        id="cta-ieee"
        data-scrollspy-id="cta-ieee"
        data-tema="gelap"
        class="seksi-reveal bg-[var(--color-midnight-blue)] text-[var(--color-paper-on-dark)]"
    >
        <div class="mx-auto max-w-7xl px-5 py-20 sm:px-8 lg:py-24 xl:pr-56">
            <x-kepala-seksi
                :judul="$localeAktif === 'id' ? 'Siap Mendaftar Keanggotaan IEEE?' : 'Ready to Apply for IEEE Membership?'"
                :konteks="$localeAktif === 'id' ? 'Lanjutkan proses melalui portal resmi IEEE pusat.' : 'Complete your application via the official IEEE headquarters portal.'"
                tema="gelap"
                tata-letak="tumpuk"
            />

            <div class="grid items-center gap-10 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <p class="max-w-[65ch] text-base leading-relaxed text-[var(--color-muted-on-dark)]">
                        {{ $localeAktif === 'id'
                            ? 'Lanjutkan pendaftaran melalui portal resmi IEEE pusat. Jika membutuhkan bantuan verifikasi kampus atau konfirmasi nomor anggota, hubungi sekretariat kami.'
                            : 'Continue your application through the official IEEE headquarters portal. Contact our secretariat if you need assistance confirming your student branch affiliation.' }}
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-6">
                        <a
                            href="https://www.ieee.org/membership/join/index.html"
                            target="_blank"
                            rel="noopener noreferrer"
                            data-cta-ieee
                            class="inline-flex items-center border border-[var(--color-golden-yellow)] bg-[var(--color-golden-yellow)] px-7 py-3.5 font-mono text-xs font-semibold tracking-[0.08em] uppercase text-[var(--color-midnight-blue)] transition-colors hover:bg-[var(--color-mustard-gold)]"
                        >
                            {{ __('publik.pendaftaran.cta_ieee') }}
                        </a>
                        <a
                            href="https://wa.me/6283185116094"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="tautan-editorial font-mono text-xs tracking-[0.08em] uppercase text-[var(--color-paper-on-dark)] hover:text-[var(--color-golden-yellow)]"
                        >
                            WhatsApp (+62 831-8511-6094)
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-tata-letak::publik>
