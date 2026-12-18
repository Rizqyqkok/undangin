// Senja Terracotta — Sunset glow pulse & feathery pampas breeze
export default function ({ gsap, ScrollTrigger, reveal }) {
    gsap.to('.t-senja-terracotta [data-sun]', {
        scale: 1.09,
        opacity: 0.78,
        duration: 4.5,
        ease: 'sine.inOut',
        yoyo: true,
        repeat: -1,
    });

    gsap.to('.t-senja-terracotta [data-breeze]', {
        rotation: '+=4',
        y: 6,
        duration: 3.8,
        ease: 'sine.inOut',
        yoyo: true,
        repeat: -1,
        stagger: 0.7,
    });

    reveal({ y: 24, duration: 0.95, ease: 'power3.out' });

    gsap.utils.toArray('.t-senja-terracotta .inv-person__photo').forEach((el) => {
        gsap.fromTo(el, { scale: 0.88, opacity: 0 }, {
            scale: 1,
            opacity: 1,
            duration: 1.05,
            ease: 'power3.out',
            scrollTrigger: { trigger: el, start: 'top 86%', once: true },
        });
    });
}
