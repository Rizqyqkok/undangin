// Songket Nusantara — Ceremonial gonjong crest entrance & stately reveals
export default function ({ gsap, ScrollTrigger, reveal }) {
    gsap.from('.t-songket-minang [data-crest]', {
        opacity: 0,
        y: -16,
        scale: 0.92,
        duration: 1.15,
        ease: 'power3.out',
    });

    reveal({ y: 24, duration: 0.95, ease: 'power3.out' });

    gsap.utils.toArray('.t-songket-minang .inv-person__photo').forEach((el) => {
        gsap.fromTo(el, { scale: 0.88, opacity: 0 }, {
            scale: 1,
            opacity: 1,
            duration: 1,
            ease: 'power3.out',
            scrollTrigger: { trigger: el, start: 'top 86%', once: true },
        });
    });
}
