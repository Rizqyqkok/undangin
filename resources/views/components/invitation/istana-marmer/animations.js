// Istana Marmer (Ultra-Premium) — Wax seal bloom, couture frame reveal, graceful editorial motion
export default function ({ gsap, ScrollTrigger, reveal }) {
    gsap.from('.t-istana-marmer [data-frame]', {
        opacity: 0,
        scale: 0.97,
        duration: 1.25,
        ease: 'power2.out',
    });

    gsap.from('.t-istana-marmer [data-seal]', {
        opacity: 0,
        scale: 0.8,
        rotation: -8,
        duration: 1.1,
        ease: 'back.out(1.4)',
    });

    gsap.to('.t-istana-marmer [data-seal]', {
        y: -5,
        duration: 3.4,
        ease: 'sine.inOut',
        yoyo: true,
        repeat: -1,
        delay: 1.1,
    });

    reveal({ y: 24, duration: 1, ease: 'power3.out' });

    gsap.utils.toArray('.t-istana-marmer .inv-person__photo').forEach((el) => {
        gsap.fromTo(el, { scale: 0.88, opacity: 0 }, {
            scale: 1,
            opacity: 1,
            duration: 1.1,
            ease: 'power3.out',
            scrollTrigger: { trigger: el, start: 'top 86%', once: true },
        });
    });
}
