// Maharaja Emas (Ultra-Premium) — Royal filigree shimmer, bokeh dust, stately glide
export default function ({ gsap, ScrollTrigger, reveal }) {
    gsap.from('.t-maharaja-emas [data-arch]', {
        opacity: 0,
        scale: 0.96,
        duration: 1.4,
        ease: 'power2.out',
    });

    gsap.from('.t-maharaja-emas [data-crest]', {
        opacity: 0,
        y: -14,
        duration: 1.1,
        ease: 'power3.out',
    });

    gsap.to('.t-maharaja-emas [data-sparkle]', {
        opacity: 0.15,
        y: -12,
        scale: 1.45,
        duration: 2.8,
        ease: 'sine.inOut',
        yoyo: true,
        repeat: -1,
        stagger: { each: 0.45, from: 'random' },
    });

    reveal({ y: 26, duration: 1.05, ease: 'power3.out' });

    gsap.utils.toArray('.t-maharaja-emas .inv-person__photo').forEach((el) => {
        gsap.fromTo(el, { scale: 0.9, opacity: 0 }, {
            scale: 1,
            opacity: 1,
            duration: 1.15,
            ease: 'power3.out',
            scrollTrigger: { trigger: el, start: 'top 86%', once: true },
        });
    });
}
