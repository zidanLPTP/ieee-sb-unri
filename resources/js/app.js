import Alpine from 'alpinejs';
import Lenis from 'lenis';
import gsap from 'gsap';
import ScrollTrigger from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

window.Alpine = Alpine;
window.gsap = gsap;
window.ScrollTrigger = ScrollTrigger;

window.kalenderAcara = function (daftarAcara = [], labelBulan = []) {
    const sekarang = new Date();
    const acaraPertama = daftarAcara.length > 0 && daftarAcara[0].tanggal
        ? new Date(`${daftarAcara[0].tanggal}T00:00:00`)
        : sekarang;

    return {
        tahun: acaraPertama.getFullYear(),
        bulan: acaraPertama.getMonth(),
        tanggalTerpilih: daftarAcara.length > 0 ? daftarAcara[0].tanggal : sekarang.toISOString().slice(0, 10),
        daftarAcara,
        labelBulan,

        get judulBulan() {
            const nama = this.labelBulan[this.bulan] || '';
            return `${nama} ${this.tahun}`;
        },

        get selKosongAwal() {
            return new Date(this.tahun, this.bulan, 1).getDay();
        },

        get daftarHari() {
            const jumlahHari = new Date(this.tahun, this.bulan + 1, 0).getDate();
            const hasil = [];

            for (let hari = 1; hari <= jumlahHari; hari++) {
                const bln = String(this.bulan + 1).padStart(2, '0');
                const tgl = String(hari).padStart(2, '0');
                const iso = `${this.tahun}-${bln}-${tgl}`;
                const acaraHariIni = this.daftarAcara.filter((a) => a.tanggal === iso);

                hasil.push({
                    angka: hari,
                    iso,
                    punyaAcara: acaraHariIni.length > 0,
                    jumlah: acaraHariIni.length,
                });
            }

            return hasil;
        },

        get acaraTerpilih() {
            return this.daftarAcara.filter((a) => a.tanggal === this.tanggalTerpilih);
        },

        pilihTanggal(iso) {
            this.tanggalTerpilih = iso;
        },

        bulanSebelumnya() {
            if (this.bulan === 0) {
                this.bulan = 11;
                this.tahun -= 1;
            } else {
                this.bulan -= 1;
            }
        },

        bulanBerikutnya() {
            if (this.bulan === 11) {
                this.bulan = 0;
                this.tahun += 1;
            } else {
                this.bulan += 1;
            }
        },

        keBulanIni() {
            const kini = new Date();
            this.tahun = kini.getFullYear();
            this.bulan = kini.getMonth();
        },
    };
};

window.galeriLightbox = function (daftarFoto = []) {
    return {
        terbuka: false,
        indeksAktif: 0,
        daftarFoto,

        get fotoAktif() {
            return this.daftarFoto[this.indeksAktif] || null;
        },

        buka(indeks) {
            if (indeks < 0 || indeks >= this.daftarFoto.length) return;
            this.indeksAktif = indeks;
            this.terbuka = true;
            document.body.style.overflow = 'hidden';
        },

        tutup() {
            this.terbuka = false;
            document.body.style.overflow = '';
        },

        sebelumnya() {
            if (!this.daftarFoto.length) return;
            this.indeksAktif = (this.indeksAktif - 1 + this.daftarFoto.length) % this.daftarFoto.length;
        },

        berikutnya() {
            if (!this.daftarFoto.length) return;
            this.indeksAktif = (this.indeksAktif + 1) % this.daftarFoto.length;
        },
    };
};

window.unggahGambarWebp = function (maksLebar = 1600, pratinjauAwal = null) {
    return {
        pratinjau: pratinjauAwal,
        sedangProses: false,
        infoUkuran: '',
        galat: '',

        async prosesFile(event) {
            const input = event.target;
            const file = input.files?.[0];
            this.galat = '';
            this.infoUkuran = '';

            if (!file) return;

            if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                this.galat = 'Format file harus JPG, PNG, atau WebP.';
                input.value = '';
                return;
            }

            this.sedangProses = true;

            try {
                const urlSementara = URL.createObjectURL(file);
                const gambar = await new Promise((resolve, reject) => {
                    const img = new Image();
                    img.onload = () => resolve(img);
                    img.onerror = () => reject(new Error('Gagal membaca berkas gambar.'));
                    img.src = urlSementara;
                });

                let lebar = gambar.naturalWidth;
                let tinggi = gambar.naturalHeight;

                if (lebar > maksLebar) {
                    tinggi = Math.round((tinggi * maksLebar) / lebar);
                    lebar = maksLebar;
                }

                const canvas = document.createElement('canvas');
                canvas.width = lebar;
                canvas.height = tinggi;

                const ctx = canvas.getContext('2d');
                ctx.drawImage(gambar, 0, 0, lebar, tinggi);
                URL.revokeObjectURL(urlSementara);

                const blobWebp = await new Promise((resolve) =>
                    canvas.toBlob((blob) => resolve(blob), 'image/webp', 0.82),
                );

                if (!blobWebp) {
                    throw new Error('Gagal mengonversi gambar ke WebP.');
                }

                const namaDasar = file.name.replace(/\.[^/.]+$/, '');
                const fileWebp = new File([blobWebp], `${namaDasar}.webp`, {
                    type: 'image/webp',
                    lastModified: Date.now(),
                });

                const dt = new DataTransfer();
                dt.items.add(fileWebp);
                input.files = dt.files;

                this.pratinjau = URL.createObjectURL(fileWebp);
                const kbAsli = Math.round(file.size / 1024);
                const kbWebp = Math.round(fileWebp.size / 1024);
                this.infoUkuran = `WebP siap diunggah: ${kbWebp} KB (asli ${kbAsli} KB, ${lebar}x${tinggi}px)`;
            } catch (err) {
                this.galat = err instanceof Error ? err.message : 'Gagal memproses gambar.';
            } finally {
                this.sedangProses = false;
            }
        },
    };
};

window.autoTerjemahAdmin = function (endpoint) {
    return {
        sedangMemproses: false,
        pesan: '',
        isGalat: false,

        async jalankan(arah) {
            const form = this.$el.closest('form');
            if (!form) return;

            const sumberAttr = arah === 'id_ke_en' ? 'data-terjemah-id' : 'data-terjemah-en';
            const targetAttr = arah === 'id_ke_en' ? 'data-terjemah-en' : 'data-terjemah-id';

            const elemenSumber = Array.from(form.querySelectorAll(`[${sumberAttr}]`));
            const fields = {};

            elemenSumber.forEach((el) => {
                const key = el.getAttribute(sumberAttr);
                if (key && el.value.trim() !== '') {
                    fields[key] = el.value;
                }
            });

            if (Object.keys(fields).length === 0) {
                this.isGalat = true;
                this.pesan = 'Isi minimal satu kolom bahasa sumber terlebih dahulu.';
                return;
            }

            this.sedangMemproses = true;
            this.isGalat = false;
            this.pesan = 'Sedang menerjemahkan...';

            try {
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const respons = await fetch(endpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': token,
                    },
                    body: JSON.stringify({ arah, fields }),
                });

                const data = await respons.json();
                if (!respons.ok) {
                    throw new Error(data.pesan || 'Gagal menerjemahkan teks.');
                }

                const hasil = data.hasil || {};
                Object.entries(hasil).forEach(([key, teks]) => {
                    const targetEl = form.querySelector(`[${targetAttr}="${key}"]`);
                    if (targetEl && typeof teks === 'string') {
                        targetEl.value = teks;
                    }
                });

                this.isGalat = false;
                this.pesan = 'Terjemahan selesai. Silakan periksa kembali sebelum menyimpan.';
            } catch (err) {
                this.isGalat = true;
                this.pesan = err instanceof Error ? err.message : 'Terjadi kesalahan saat menerjemahkan.';
            } finally {
                this.sedangMemproses = false;
            }
        },
    };
};

Alpine.start();

const kurangiGerak = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

if (!kurangiGerak) {
    const lenis = new Lenis({
        duration: 1.05,
        smoothWheel: true,
    });

    lenis.on('scroll', ScrollTrigger.update);

    gsap.ticker.add((waktu) => {
        lenis.raf(waktu * 1000);
    });
    gsap.ticker.lagSmoothing(0);

    window.lenis = lenis;
}

document.addEventListener('DOMContentLoaded', () => {
    inisialisasiScrollspy();
    inisialisasiProgresGulir();
    inisialisasiRevealEditorial();
    inisialisasiStackingDepartemen();
});

function inisialisasiScrollspy() {
    const daftarSeksi = Array.from(document.querySelectorAll('section[data-scrollspy-id]'));
    const navKanan = document.querySelector('[data-scrollspy-nav]');
    const backdrop = document.querySelector('[data-scrollspy-backdrop]');
    const navIdle = document.querySelector('[data-scrollspy-idle]');
    const navProporsional = document.querySelector('[data-scrollspy-proporsional]');
    const ticksIdle = document.querySelector('[data-ticks-idle]');
    const ticksHover = document.querySelector('[data-ticks-hover]');
    const viewportBand = document.querySelector('[data-viewport-band]');
    const kursorGaris = document.querySelector('[data-kursor-garis]');
    const penggarisKanan = document.querySelector('[data-penggaris-kanan]');
    const progressTick = document.querySelector('[data-scroll-progress-tick]');
    const progressLabel = document.querySelector('[data-scroll-progress-label]');
    const daftarTautan = Array.from(document.querySelectorAll('[data-scrollspy-target]'));
    const daftarTautanProp = Array.from(document.querySelectorAll('[data-scrollspy-prop-target]'));

    if (!daftarSeksi.length || !navKanan) {
        return;
    }

    const aturModeHover = (aktif) => {
        navKanan.dataset.hover = aktif ? 'true' : 'false';

        if (backdrop) {
            backdrop.classList.toggle('hidden', !aktif);
            backdrop.classList.toggle('backdrop-blur-sm', aktif);
        }
        if (navIdle) {
            navIdle.classList.toggle('hidden', aktif);
            navIdle.classList.toggle('flex', !aktif);
        }
        if (navProporsional) {
            navProporsional.classList.toggle('hidden', !aktif);
            navProporsional.classList.toggle('block', aktif);
        }
        if (ticksIdle) {
            ticksIdle.classList.toggle('hidden', aktif);
            ticksIdle.classList.toggle('flex', !aktif);
        }
        if (ticksHover) {
            ticksHover.classList.toggle('hidden', !aktif);
            ticksHover.classList.toggle('flex', aktif);
        }
        if (viewportBand) viewportBand.classList.toggle('hidden', !aktif);
        if (kursorGaris && !aktif) kursorGaris.classList.add('hidden');

        if (aktif) {
            posisikanLabelProporsional();
        }
    };

    const posisikanLabelProporsional = () => {
        if (!navProporsional || !daftarTautanProp.length) return;
        const tinggiTotal = Math.max(1, document.documentElement.scrollHeight);
        const tinggiPanel = navProporsional.getBoundingClientRect().height || (window.innerHeight - 64);
        const jarakMinPersen = (24 / Math.max(1, tinggiPanel)) * 100;

        let posisiSebelumnya = -10;
        daftarTautanProp.forEach((tautan) => {
            const target = document.getElementById(tautan.dataset.scrollspyPropTarget);
            if (!target) return;

            const topAsli = target.getBoundingClientRect().top + window.scrollY;
            let persen = Math.min(94, Math.max(6, (topAsli / tinggiTotal) * 100));

            if (persen - posisiSebelumnya < jarakMinPersen) {
                persen = Math.min(96, posisiSebelumnya + jarakMinPersen);
            }
            posisiSebelumnya = persen;
            tautan.style.top = `${persen.toFixed(1)}%`;
        });
    };

    navKanan.addEventListener('mouseenter', () => aturModeHover(true));
    navKanan.addEventListener('mouseleave', () => aturModeHover(false));
    navKanan.addEventListener('mousemove', (e) => {
        if (!kursorGaris || navKanan.dataset.hover !== 'true') return;
        const rect = navKanan.getBoundingClientRect();
        const y = Math.max(0, Math.min(rect.height, e.clientY - rect.top));
        kursorGaris.style.top = `${y}px`;
        kursorGaris.classList.remove('hidden');
    });

    const perbaruiPosisiItemKontinu = () => {
        if (!navIdle || !daftarTautan.length) return;
        const tinggiPanel = navIdle.getBoundingClientRect().height || (window.innerHeight - 64);
        const total = daftarTautan.length;
        const tinggiDokumen = document.documentElement.scrollHeight;
        const winH = window.innerHeight;
        const maxScroll = Math.max(1, tinggiDokumen - winH - 24);
        const scrollSekarang = Math.min(maxScroll, Math.max(0, window.scrollY));
        const batasBawah = window.scrollY + winH >= tinggiDokumen - 24;

        // Hitung titik batas terurut naik secara ketat agar jendela transisi tidak pernah tumpang tindih
        const batas = [0];
        if (total > 1) {
            const minGap = Math.max(16, maxScroll / Math.max(2, total * 2.5));
            for (let idx = 1; idx < total; idx++) {
                const seksi = daftarSeksi[idx];
                const seksiTop = seksi ? (seksi.getBoundingClientRect().top + window.scrollY) : (idx * (maxScroll / total));
                const ideal = Math.max(minGap * idx, Math.min(maxScroll - minGap * (total - 1 - idx), seksiTop - winH * 0.35));
                const nilai = Math.max(batas[idx - 1] + minGap, ideal);
                batas.push(Math.min(maxScroll, nilai));
            }
        }

        daftarTautan.forEach((tautan, idx) => {
            const topY = 24 + idx * 24;
            const bottomY = Math.max(topY + 48, tinggiPanel - 28 - (total - 1 - idx) * 24);
            const labelEl = tautan.querySelector('[data-scrollspy-label]');
            const garisEl = tautan.querySelector('[data-scrollspy-garis]');

            let progres = 0;
            if (idx === 0 || batasBawah) {
                progres = 1;
            } else if (kurangiGerak) {
                progres = scrollSekarang >= batas[idx] ? 1 : 0;
            } else {
                const low = idx === 1 ? 0 : (batas[idx - 1] + batas[idx]) / 2;
                const high = idx === total - 1 ? maxScroll : (batas[idx] + batas[idx + 1]) / 2;
                const jarakKiri = batas[idx] - low;
                const jarakKanan = high - batas[idx];
                const halfSpan = Math.max(4, Math.min(jarakKiri * 0.85, jarakKanan * 0.85, winH * 0.16));
                const mulai = batas[idx] - halfSpan;
                const selesai = batas[idx] + halfSpan;
                const rentang = Math.max(1, selesai - mulai);
                const raw = Math.min(1, Math.max(0, (scrollSekarang - mulai) / rentang));
                progres = raw <= 0 ? 0 : raw >= 1 ? 1 : raw * raw * (3 - 2 * raw);
            }

            const dalamTransisi = !kurangiGerak && progres > 0 && progres < 1;
            const y = bottomY + (topY - bottomY) * progres;
            const sudut = dalamTransisi ? -90 * Math.sin(progres * Math.PI) : 0;

            tautan.dataset.scrollspyProgres = progres.toFixed(3);
            tautan.dataset.scrollspySudut = sudut.toFixed(1);
            tautan.style.transform = `translate3d(0, ${y.toFixed(1)}px, 0)`;

            if (labelEl) {
                labelEl.style.transform = `rotate(${sudut.toFixed(1)}deg)`;
            }
            if (garisEl) {
                if (dalamTransisi) {
                    garisEl.style.transitionDuration = '0ms';
                    garisEl.style.opacity = '0';
                    garisEl.style.transform = 'scaleX(0)';
                } else {
                    garisEl.style.transitionDuration = kurangiGerak ? '0ms' : '150ms';
                    garisEl.style.opacity = '1';
                    garisEl.style.transform = 'scaleX(1)';
                }
            }
        });
    };

    const aturSeksiAktif = (idAktif, temaAktif) => {
        navKanan.dataset.temaAktif = temaAktif || 'terang';
        const temaGelap = temaAktif === 'gelap';

        perbaruiPosisiItemKontinu();

        if (backdrop) {
            backdrop.classList.toggle('bg-[#151442]/45', temaGelap);
            backdrop.classList.toggle('bg-[#F8F7F4]/65', !temaGelap);
        }

        daftarTautan.forEach((tautan) => {
            tautan.style.textShadow = temaGelap
                ? '0 1px 6px rgba(21, 20, 66, 0.55)'
                : '0 1px 6px rgba(248, 247, 244, 0.85)';
        });

        if (penggarisKanan) {
            penggarisKanan.classList.toggle('border-[var(--color-hairline-dark)]', temaGelap);
            penggarisKanan.classList.toggle('text-[var(--color-muted-on-dark)]', temaGelap);
            penggarisKanan.classList.toggle('border-[var(--color-hairline-light)]', !temaGelap);
            penggarisKanan.classList.toggle('text-[var(--color-ink-muted)]', !temaGelap);
        }

        if (progressTick) {
            progressTick.classList.toggle('bg-[var(--color-golden-yellow)]', temaGelap);
            progressTick.classList.toggle('bg-[var(--color-steel-blue)]', !temaGelap);
        }

        if (progressLabel) {
            progressLabel.classList.toggle('bg-[var(--color-midnight-blue)]', temaGelap);
            progressLabel.classList.toggle('text-[var(--color-golden-yellow)]', temaGelap);
            progressLabel.classList.toggle('bg-[var(--color-paper)]', !temaGelap);
            progressLabel.classList.toggle('text-[var(--color-steel-blue)]', !temaGelap);
        }

        if (viewportBand) {
            viewportBand.classList.toggle('border-[var(--color-golden-yellow)]/50', temaGelap);
            viewportBand.classList.toggle('bg-[var(--color-golden-yellow)]/10', temaGelap);
            viewportBand.classList.toggle('border-[var(--color-steel-blue)]/50', !temaGelap);
            viewportBand.classList.toggle('bg-[var(--color-steel-blue)]/10', !temaGelap);
        }

        if (kursorGaris) {
            kursorGaris.classList.toggle('bg-[var(--color-golden-yellow)]/75', temaGelap);
            kursorGaris.classList.toggle('bg-[var(--color-steel-blue)]/75', !temaGelap);
        }

        daftarTautan.forEach((tautan) => {
            const cocok = tautan.dataset.scrollspyTarget === idAktif;
            const garis = tautan.querySelector('[data-scrollspy-garis]');

            tautan.setAttribute('aria-current', cocok ? 'true' : 'false');

            tautan.classList.remove(
                'text-sm',
                'text-[11px]',
                'font-bold',
                'font-normal',
                'text-[var(--color-midnight-blue)]',
                'text-[var(--color-golden-yellow)]',
                'text-[var(--color-ink-muted)]',
                'text-[var(--color-muted-on-dark)]',
                'opacity-50',
                'opacity-100',
            );

            if (cocok) {
                tautan.classList.add('text-sm', 'font-bold', 'opacity-100');
                tautan.classList.add(temaGelap ? 'text-[var(--color-golden-yellow)]' : 'text-[var(--color-midnight-blue)]');
                if (garis) {
                    garis.classList.remove('w-2.5');
                    garis.classList.add('w-5');
                }
            } else {
                tautan.classList.add('text-[11px]', 'font-normal', 'opacity-50');
                tautan.classList.add(temaGelap ? 'text-[var(--color-muted-on-dark)]' : 'text-[var(--color-ink-muted)]');
                if (garis) {
                    garis.classList.remove('w-5');
                    garis.classList.add('w-2.5');
                }
            }
        });

        daftarTautanProp.forEach((tautan) => {
            const cocok = tautan.dataset.scrollspyPropTarget === idAktif;
            tautan.setAttribute('aria-current', cocok ? 'true' : 'false');
            tautan.classList.remove(
                'font-bold',
                'opacity-100',
                'opacity-60',
                'text-[var(--color-golden-yellow)]',
                'text-[var(--color-midnight-blue)]',
                'text-[var(--color-muted-on-dark)]',
                'text-[var(--color-ink-muted)]',
            );

            if (cocok) {
                tautan.classList.add('font-bold', 'opacity-100');
                tautan.classList.add(temaGelap ? 'text-[var(--color-golden-yellow)]' : 'text-[var(--color-midnight-blue)]');
            } else {
                tautan.classList.add('opacity-60');
                tautan.classList.add(temaGelap ? 'text-[var(--color-muted-on-dark)]' : 'text-[var(--color-ink-muted)]');
            }
        });
    };

    const perbaruiDariPosisi = () => {
        const tinggiDokumen = document.documentElement.scrollHeight;
        const batasBawah = window.scrollY + window.innerHeight >= tinggiDokumen - 24;
        const titikBaca = window.scrollY + Math.min(240, window.innerHeight * 0.34);

        if (batasBawah) {
            const terakhir = daftarSeksi[daftarSeksi.length - 1];
            aturSeksiAktif(terakhir.dataset.scrollspyId, terakhir.dataset.tema, titikBaca);
            return;
        }

        let kandidat = daftarSeksi[0];

        for (const seksi of daftarSeksi) {
            const posisiAtas = seksi.getBoundingClientRect().top + window.scrollY;
            if (posisiAtas <= titikBaca) {
                kandidat = seksi;
            }
        }

        aturSeksiAktif(kandidat.dataset.scrollspyId, kandidat.dataset.tema, titikBaca);
    };

    let terjadwal = false;
    const jadwalkanPembaruan = () => {
        if (terjadwal) return;
        terjadwal = true;
        requestAnimationFrame(() => {
            terjadwal = false;
            perbaruiDariPosisi();
        });
    };

    const observer = new IntersectionObserver(
        () => jadwalkanPembaruan(),
        {
            rootMargin: '-20% 0px -50% 0px',
            threshold: [0, 0.25, 0.5],
        },
    );

    daftarSeksi.forEach((seksi) => observer.observe(seksi));
    window.addEventListener('scroll', jadwalkanPembaruan, { passive: true });
    window.addEventListener('resize', jadwalkanPembaruan, { passive: true });

    // Set state awal sesuai seksi pertama
    perbaruiDariPosisi();

    [...daftarTautan, ...daftarTautanProp].forEach((tautan) => {
        tautan.addEventListener('click', (e) => {
            e.preventDefault();
            const idTarget = tautan.dataset.scrollspyTarget || tautan.dataset.scrollspyPropTarget;
            const elemenTarget = document.getElementById(idTarget);
            if (!elemenTarget) return;

            const offsetHeader = 84;
            if (window.lenis && !kurangiGerak) {
                window.lenis.scrollTo(elemenTarget, { offset: -offsetHeader });
            } else {
                const posisi = elemenTarget.getBoundingClientRect().top + window.scrollY - offsetHeader;
                window.scrollTo({
                    top: posisi,
                    behavior: kurangiGerak ? 'auto' : 'smooth',
                });
            }
        });
    });
}

function inisialisasiProgresGulir() {
    const indikator = document.querySelector('[data-scroll-progress-indicator]');
    const labelPersen = document.querySelector('[data-scroll-progress-label]');
    const viewportBand = document.querySelector('[data-viewport-band]');
    if (!indikator) return;

    const perbarui = () => {
        const tinggiTotal = Math.max(1, document.documentElement.scrollHeight);
        const tinggiGulir = tinggiTotal - window.innerHeight;
        const rasio = tinggiGulir > 0 ? Math.min(1, Math.max(0, window.scrollY / tinggiGulir)) : 0;
        const persen = Math.round(rasio * 100);
        const posisiTop = Math.min(96, Math.max(4, Math.round(rasio * 92) + 4));

        indikator.style.top = `${posisiTop}%`;
        if (labelPersen) {
            labelPersen.textContent = `${String(persen).padStart(3, '0')}%`;
        }

        if (viewportBand) {
            const topBand = (window.scrollY / tinggiTotal) * 100;
            const tinggiBand = Math.max(5, (window.innerHeight / tinggiTotal) * 100);
            viewportBand.style.top = `${topBand.toFixed(1)}%`;
            viewportBand.style.height = `${tinggiBand.toFixed(1)}%`;
        }
    };

    window.addEventListener('scroll', perbarui, { passive: true });
    window.addEventListener('resize', perbarui, { passive: true });
    perbarui();
}

function inisialisasiRevealEditorial() {
    const elemen = Array.from(document.querySelectorAll('[data-reveal-konten]'));
    if (!elemen.length) return;

    const tampilkanTajam = (el) => {
        gsap.set(el, {
            filter: 'blur(0px)',
            opacity: 1,
            y: 0,
            clearProps: 'will-change',
        });
        el.setAttribute('data-reveal-konten', 'tajam');
    };

    if (kurangiGerak) {
        elemen.forEach(tampilkanTajam);
        return;
    }

    elemen.forEach((el) => {
        const rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight * 0.9) {
            tampilkanTajam(el);
            return;
        }

        el.style.willChange = 'filter, opacity, transform';

        gsap.fromTo(
            el,
            { filter: 'blur(12px)', opacity: 0.1, y: 24 },
            {
                filter: 'blur(0px)',
                opacity: 1,
                y: 0,
                ease: 'none',
                scrollTrigger: {
                    trigger: el,
                    start: 'top 95%',
                    end: 'top 55%',
                    scrub: 0.65,
                    onLeave: () => {
                        el.style.willChange = 'auto';
                        el.setAttribute('data-reveal-konten', 'tajam');
                    },
                    onEnterBack: () => {
                        el.style.willChange = 'filter, opacity, transform';
                    },
                },
            },
        );
    });
}

function inisialisasiStackingDepartemen() {
    const kartu = Array.from(document.querySelectorAll('[data-departemen-card]'));
    if (kartu.length < 2 || kurangiGerak) return;

    kartu.forEach((el, index) => {
        if (index === kartu.length - 1) return;
        const kartuBerikutnya = kartu[index + 1];

        gsap.to(el, {
            scale: 0.96,
            ease: 'none',
            scrollTrigger: {
                trigger: kartuBerikutnya,
                start: 'top 55%',
                end: 'top 18%',
                scrub: true,
            },
        });
    });
}
