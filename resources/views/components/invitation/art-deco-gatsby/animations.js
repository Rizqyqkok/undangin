// Art Deco Gatsby — Radiant brass sunburst reveal & geometric precision
export default function ({ gsap, ScrollTrigger, reveal }) {
    gsap.from('.t-art-deco-gatsby [data-frame]', {
        opacity: 0,
        scale: 0.96,
        duration: 1.2,
        ease: 'power3.out',
    });

    gsap.from('.t-art-deco-gatsby [data-fan]', {
        opacity: 0,
        scale: 0.82,
        transformOrigin: '50% 90%',
        duration: 1.15,
        ease: 'power3.out',
    });

    reveal({ y: 22, duration: 0.9, ease: 'power3.out' });

    gsap.utils.toArray('.t-art-deco-gatsby .inv-person__photo').forEach((el) => {
        gsap.fromTo(el, { scale: 0.9, opacity: 0 }, {
            scale: 1,
            opacity: 1,
            duration: 0.95,
            ease: 'power3.out',
            scrollTrigger: { trigger: el, start: 'top 86%', once: true },
        });
    });
}
