// Taman Malam — Revolving celestial astrolabe, twinkling starlight & floating crescent moon
export default function ({ gsap, ScrollTrigger, reveal }) {
    gsap.to('.t-taman-malam [data-orbit]', {
        rotation: 360,
        duration: 72,
        ease: 'none',
        repeat: -1,
    });

    gsap.to('.t-taman-malam [data-twinkle]', {
        opacity: 0.2,
        scale: 0.65,
        transformOrigin: 'center center',
        duration: 2.2,
        ease: 'sine.inOut',
        yoyo: true,
        repeat: -1,
        stagger: { each: 0.35, from: 'random' },
    });

    gsap.to('.t-taman-malam [data-moon]', {
        y: -6,
        rotation: 4,
        duration: 3.8,
        ease: 'sine.inOut',
        yoyo: true,
        repeat: -1,
    });

    reveal({ y: 24, duration: 1, ease: 'power3.out' });

    gsap.utils.toArray('.t-taman-malam .inv-person__photo').forEach((el) => {
        gsap.fromTo(el, { scale: 0.86, opacity: 0 }, {
            scale: 1,
            opacity: 1,
            duration: 1.05,
            ease: 'power3.out',
            scrollTrigger: { trigger: el, start: 'top 86%', once: true },
        });
    });
}
