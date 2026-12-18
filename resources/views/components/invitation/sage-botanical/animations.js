// Sage Botanical — Gentle organic breeze sway & botanical bloom reveals
export default function ({ gsap, ScrollTrigger, reveal }) {
    gsap.to('.t-sage-botanical [data-sway]', {
        rotation: '+=4.5',
        y: 8,
        duration: 4.2,
        ease: 'sine.inOut',
        yoyo: true,
        repeat: -1,
        stagger: 1.1,
    });

    reveal({ y: 24, duration: 0.95, ease: 'power3.out' });

    gsap.utils.toArray('.t-sage-botanical .inv-person__photo').forEach((el) => {
        gsap.fromTo(el, { scale: 0.88, opacity: 0 }, {
            scale: 1,
            opacity: 1,
            duration: 1.05,
            ease: 'power3.out',
            scrollTrigger: { trigger: el, start: 'top 86%', once: true },
        });
    });
}
