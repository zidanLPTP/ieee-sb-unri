import Alpine from 'alpinejs';
import Lenis from 'lenis';
import gsap from 'gsap';

window.Alpine = Alpine;
window.gsap = gsap;

Alpine.start();

// Inisialisasi smooth scroll Lenis dengan menghormati preferensi reduced-motion pengguna
const kurangiGerak = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

if (!kurangiGerak) {
    const lenis = new Lenis({
        duration: 1.1,
        smoothWheel: true,
    });

    function raf(waktu) {
        lenis.raf(waktu);
        requestAnimationFrame(raf);
    }

    requestAnimationFrame(raf);
    window.lenis = lenis;
}
