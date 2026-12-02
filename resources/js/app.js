import Alpine from 'alpinejs';
import Lenis from 'lenis';
import gsap from 'gsap';

window.Alpine = Alpine;
window.gsap = gsap;

Alpine.start();

const kurangiGerak = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

if (!kurangiGerak) {
    const lenis = new Lenis({
        duration: 1.05,
        smoothWheel: true,
    });

    function raf(waktu) {
        lenis.raf(waktu);
        requestAnimationFrame(raf);
    }

    requestAnimationFrame(raf);
    window.lenis = lenis;
}

document.addEventListener('DOMContentLoaded', () => {
    inisialisasiScrollspy();
    inisialisasiProgresGulir();
    inisialisasiRevealEditorial();
});

function inisialisasiScrollspy() {
    const daftarSeksi = Array.from(document.querySelectorAll('section[data-scrollspy-id]'));
    const navKanan = document.querySelector('[data-scrollspy-nav]');
    const daftarTautan = Array.from(document.querySelectorAll('[data-scrollspy-target]'));

    if (!daftarSeksi.length || !navKanan || !daftarTautan.length) {
        return;
    }

    const aturSeksiAktif = (idAktif, temaAktif) => {
        navKanan.dataset.temaAktif = temaAktif || 'terang';

        const temaGelap = temaAktif === 'gelap';
        const labelJudul = navKanan.querySelector('[data-scrollspy-heading]');
        if (labelJudul) {
            labelJudul.classList.toggle('text-[var(--color-muted-on-dark)]', temaGelap);
            labelJudul.classList.toggle('text-[var(--color-ink-muted)]', !temaGelap);
        }

        daftarTautan.forEach((tautan) => {
            const cocok = tautan.dataset.scrollspyTarget === idAktif;
            const garis = tautan.querySelector('[data-scrollspy-line]');

            tautan.setAttribute('aria-current', cocok ? 'true' : 'false');

            tautan.classList.remove(
                'font-semibold',
                'font-normal',
                'text-[var(--color-midnight-blue)]',
                'text-[var(--color-golden-yellow)]',
                'text-[var(--color-ink-muted)]',
                'text-[var(--color-muted-on-dark)]',
                'opacity-65',
                'opacity-100',
            );

            if (cocok) {
                tautan.classList.add('font-semibold', 'opacity-100');
                tautan.classList.add(temaGelap ? 'text-[var(--color-golden-yellow)]' : 'text-[var(--color-midnight-blue)]');
                if (garis) {
                    garis.classList.remove('w-3', 'opacity-30');
                    garis.classList.add('w-6', 'opacity-100');
                }
            } else {
                tautan.classList.add('font-normal', 'opacity-65');
                tautan.classList.add(temaGelap ? 'text-[var(--color-muted-on-dark)]' : 'text-[var(--color-ink-muted)]');
                if (garis) {
                    garis.classList.remove('w-6', 'opacity-100');
                    garis.classList.add('w-3', 'opacity-30');
                }
            }
        });
    };

    const observer = new IntersectionObserver(
        (entries) => {
            const terlihat = entries
                .filter((entry) => entry.isIntersecting)
                .sort((a, b) => b.intersectionRatio - a.intersectionRatio);

            if (terlihat.length > 0) {
                const target = terlihat[0].target;
                aturSeksiAktif(target.dataset.scrollspyId, target.dataset.tema);
            }
        },
        {
            rootMargin: '-25% 0px -55% 0px',
            threshold: [0, 0.2, 0.5, 0.8],
        },
    );

    daftarSeksi.forEach((seksi) => observer.observe(seksi));

    // Set state awal sesuai seksi pertama
    aturSeksiAktif(daftarSeksi[0].dataset.scrollspyId, daftarSeksi[0].dataset.tema);

    daftarTautan.forEach((tautan) => {
        tautan.addEventListener('click', (e) => {
            e.preventDefault();
            const idTarget = tautan.dataset.scrollspyTarget;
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
    const bilah = document.querySelector('[data-scroll-progress-bar]');
    const labelPersen = document.querySelector('[data-scroll-progress-label]');
    if (!bilah) return;

    const perbarui = () => {
        const tinggiGulir = document.documentElement.scrollHeight - window.innerHeight;
        const rasio = tinggiGulir > 0 ? Math.min(1, Math.max(0, window.scrollY / tinggiGulir)) : 0;
        const persen = Math.round(rasio * 100);

        bilah.style.height = `${persen}%`;
        if (labelPersen) {
            labelPersen.textContent = `${String(persen).padStart(2, '0')}%`;
        }
    };

    window.addEventListener('scroll', perbarui, { passive: true });
    window.addEventListener('resize', perbarui, { passive: true });
    perbarui();
}

function inisialisasiRevealEditorial() {
    const elemen = Array.from(document.querySelectorAll('.seksi-reveal'));
    if (!elemen.length) return;

    if (kurangiGerak || !('IntersectionObserver' in window)) {
        elemen.forEach((el) => el.classList.add('terlihat'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('terlihat');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.12 },
    );

    elemen.forEach((el) => observer.observe(el));
}
