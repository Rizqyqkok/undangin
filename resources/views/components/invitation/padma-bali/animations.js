// Padma Ubud — Blooming lotus crest & gently turning temple mandala
export default function ({ gsap, ScrollTrigger, reveal }) {
    gsap.to('.t-padma-bali [data-mandala]', {
        rotation: 360,
        duration: 80,
        ease: 'none',
        repeat: -1,
    });

    gsap.from('.t-padma-bali [data-lotus]', {
        opacity: 0,
        scale: 0.86,
        duration: 1.15,
        ease: 'power3.out',
    });

    reveal({ y: 24, duration: 0.95, ease: 'power3.out' });

    gsap.utils.toArray('.t-padma-bali .inv-person__photo').forEach((el) => {
        gsap.fromTo(el, { scale: 0.88, opacity: 0 }, {
            scale: 1,
            opacity: 1,
            duration: 1,
            ease: 'power3.out',
            scrollTrigger: { trigger: el, start: 'top 86%', once: true },
        });
    });
}
