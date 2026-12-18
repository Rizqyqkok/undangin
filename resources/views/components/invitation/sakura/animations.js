// Sakura Bloom animations. Loaded lazily (only when motion is allowed) by resources/js/invitation.js.
// Only transform/opacity are animated so there is no layout shift (CLS stays 0).
export default function ({ gsap, ScrollTrigger, reveal }) {
    gsap.to('.t-sakura [data-float]', {
        y: 10,
        rotation: '+=6',
        duration: 4,
        ease: 'sine.inOut',
        yoyo: true,
        repeat: -1,
        stagger: 0.8,
    });

    reveal();

    gsap.utils.toArray('.t-sakura .inv-person__photo').forEach((el) => {
        gsap.fromTo(el, { scale: 0.85, opacity: 0 }, {
            scale: 1, opacity: 1, duration: 1, ease: 'back.out(1.6)',
            scrollTrigger: { trigger: el, start: 'top 85%', once: true },
        });
    });
}
