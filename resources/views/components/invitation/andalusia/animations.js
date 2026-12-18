// Andalusia Islami — Revolving 8-point Rub el Hizb rosettes & serene arch reveal
export default function ({ gsap, ScrollTrigger, reveal }) {
    gsap.to('.t-andalusia [data-spin]', {
        rotation: 360,
        duration: 46,
        ease: 'none',
        repeat: -1,
    });

    gsap.from('.t-andalusia [data-arch]', {
        opacity: 0,
        scale: 0.96,
        duration: 1.2,
        ease: 'power2.out',
    });

    reveal({ y: 24, duration: 0.95, ease: 'power3.out' });

    gsap.utils.toArray('.t-andalusia .inv-person__photo').forEach((el) => {
        gsap.fromTo(el, { scale: 0.88, opacity: 0 }, {
            scale: 1,
            opacity: 1,
            duration: 1,
            ease: 'power3.out',
            scrollTrigger: { trigger: el, start: 'top 86%', once: true },
        });
    });
}
