// Vogue Editorial — Swiss hairline rule draw & crisp fashion-editorial cadence
export default function ({ gsap, ScrollTrigger, reveal }) {
    gsap.from('.t-vogue-editorial [data-rule]', {
        scaleX: 0,
        opacity: 0,
        duration: 1.05,
        ease: 'power4.out',
        stagger: 0.15,
    });

    reveal({ y: 20, duration: 0.85, ease: 'power3.out' });

    gsap.utils.toArray('.t-vogue-editorial .inv-person__photo').forEach((el) => {
        gsap.fromTo(el, { y: 24, opacity: 0 }, {
            y: 0,
            opacity: 1,
            duration: 0.9,
            ease: 'power3.out',
            scrollTrigger: { trigger: el, start: 'top 86%', once: true },
        });
    });
}
