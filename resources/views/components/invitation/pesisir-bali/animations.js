// Pesisir Bali — Gentle ocean swell & drifting frangipani blossoms
export default function ({ gsap, ScrollTrigger, reveal }) {
    gsap.to('.t-pesisir-bali [data-drift]', {
        y: 8,
        rotation: '+=8',
        duration: 4.5,
        ease: 'sine.inOut',
        yoyo: true,
        repeat: -1,
        stagger: 0.9,
    });

    gsap.to('.t-pesisir-bali [data-wave]', {
        x: 12,
        duration: 5.5,
        ease: 'sine.inOut',
        yoyo: true,
        repeat: -1,
    });

    reveal({ y: 24, duration: 0.95, ease: 'power3.out' });

    gsap.utils.toArray('.t-pesisir-bali .inv-person__photo').forEach((el) => {
        gsap.fromTo(el, { scale: 0.88, opacity: 0 }, {
            scale: 1,
            opacity: 1,
            duration: 1,
            ease: 'power3.out',
            scrollTrigger: { trigger: el, start: 'top 86%', once: true },
        });
    });
}
