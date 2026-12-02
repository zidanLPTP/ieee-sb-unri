@php
    $seksiScrollspy = [
        ['id' => 'profil-akun', 'label' => 'Profil & Email'],
        ['id' => 'keamanan-password', 'label' => 'Keamanan Password'],
    ];
@endphp

<x-tata-letak::admin
    judul="Pengaturan Akun | Admin IEEE SB UNRI"
    :seksi-scrollspy="$seksiScrollspy"
>
    <section data-scrollspy-id="profil-akun" data-tema="terang">
        <div class="border-b border-[var(--color-hairline-light)] pb-6">
            <p class="font-mono text-[11px] tracking-[0.08em] uppercase text-[var(--color-muted-gold)]">
                Akun Administrator
            </p>
            <h1 class="mt-2 font-display text-3xl font-bold tracking-tight text-[var(--color-deep-navy)]">
                Pengaturan Akun
            </h1>
            <p class="mt-2 max-w-[65ch] text-sm text-[var(--color-ink-muted)]">
                Perbarui nama tampilan, alamat email masuk, dan password akun pengelola CMS.
            </p>
        </div>

        <form method="POST" action="{{ route('admin.akun.perbarui') }}" class="mt-8 space-y-8">
            @csrf
            @method('PUT')

            <div class="grid gap-6 border border-[var(--color-hairline-light)] bg-[var(--color-surface)] p-6 sm:p-8 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <h2 class="font-display text-lg font-semibold text-[var(--color-deep-navy)]">
                        Identitas Masuk
                    </h2>
                    <p class="mt-2 text-xs leading-relaxed text-[var(--color-ink-muted)]">
                        Mengubah alamat email memerlukan konfirmasi password saat ini untuk mencegah pengambilalihan akun.
                    </p>
                </div>

                <div class="space-y-5 lg:col-span-8">
                    <div>
                        <label for="nama" class="block font-mono text-xs tracking-[0.06em] uppercase text-[var(--color-deep-navy)]">
                            Nama Lengkap
                        </label>
                        <input
                            id="nama"
                            name="nama"
                            type="text"
                            value="{{ old('nama', $pengguna->nama) }}"
                            required
                            maxlength="120"
                            class="mt-2 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3.5 py-2.5 text-sm text-[var(--color-ink)] focus:border-[var(--color-steel-blue)] focus:outline-none"
                        >
                        <x-error-kolom kolom="nama" />
                    </div>

                    <div>
                        <label for="email" class="block font-mono text-xs tracking-[0.06em] uppercase text-[var(--color-deep-navy)]">
                            Alamat Email Admin
                        </label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email', $pengguna->email) }}"
                            required
                            maxlength="255"
                            class="mt-2 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3.5 py-2.5 text-sm text-[var(--color-ink)] focus:border-[var(--color-steel-blue)] focus:outline-none"
                        >
                        <x-error-kolom kolom="email" />
                    </div>
                </div>
            </div>

            <div
                id="keamanan-password"
                data-scrollspy-id="keamanan-password"
                data-tema="terang"
                class="grid gap-6 border border-[var(--color-hairline-light)] bg-[var(--color-surface)] p-6 sm:p-8 lg:grid-cols-12"
            >
                <div class="lg:col-span-4">
                    <h2 class="font-display text-lg font-semibold text-[var(--color-deep-navy)]">
                        Keamanan Password
                    </h2>
                    <p class="mt-2 text-xs leading-relaxed text-[var(--color-ink-muted)]">
                        Kosongkan password baru jika tidak ingin menggantinya. Password baru minimal 10 karakter dengan kombinasi huruf dan angka.
                    </p>
                </div>

                <div class="space-y-5 lg:col-span-8">
                    <div>
                        <label for="password_saat_ini" class="block font-mono text-xs tracking-[0.06em] uppercase text-[var(--color-deep-navy)]">
                            Password Saat Ini
                        </label>
                        <input
                            id="password_saat_ini"
                            name="password_saat_ini"
                            type="password"
                            autocomplete="current-password"
                            class="mt-2 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3.5 py-2.5 text-sm text-[var(--color-ink)] focus:border-[var(--color-steel-blue)] focus:outline-none"
                        >
                        <x-error-kolom kolom="password_saat_ini" />
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="password_baru" class="block font-mono text-xs tracking-[0.06em] uppercase text-[var(--color-deep-navy)]">
                                Password Baru
                            </label>
                            <input
                                id="password_baru"
                                name="password_baru"
                                type="password"
                                autocomplete="new-password"
                                minlength="10"
                                class="mt-2 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3.5 py-2.5 text-sm text-[var(--color-ink)] focus:border-[var(--color-steel-blue)] focus:outline-none"
                            >
                            <x-error-kolom kolom="password_baru" />
                        </div>

                        <div>
                            <label for="password_baru_confirmation" class="block font-mono text-xs tracking-[0.06em] uppercase text-[var(--color-deep-navy)]">
                                Konfirmasi Password Baru
                            </label>
                            <input
                                id="password_baru_confirmation"
                                name="password_baru_confirmation"
                                type="password"
                                autocomplete="new-password"
                                minlength="10"
                                class="mt-2 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3.5 py-2.5 text-sm text-[var(--color-ink)] focus:border-[var(--color-steel-blue)] focus:outline-none"
                            >
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end border-t border-[var(--color-hairline-light)] pt-6">
                <button
                    type="submit"
                    class="border border-[var(--color-midnight-blue)] bg-[var(--color-midnight-blue)] px-6 py-3 font-mono text-xs font-semibold tracking-[0.08em] uppercase text-[var(--color-golden-yellow)] transition-colors hover:bg-[var(--color-deep-navy)]"
                >
                    Simpan Perubahan Akun
                </button>
            </div>
        </form>
    </section>
</x-tata-letak::admin>
