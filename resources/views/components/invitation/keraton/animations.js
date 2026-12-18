// Keraton animations: slow-rotating kawung ornaments, gunungan "breathing", gold reveals.
export default function ({ gsap, reveal }) {
    gsap.to('.t-keraton [data-spin]', { rotation: 360, duration: 60, ease: 'none', repeat: -1 });
    gsap.fromTo('.t-keraton [data-gunungan]', { scale: 0.96 }, { scale: 1.04, duration: 3, ease: 'sine.inOut', yoyo: true, repeat: -1 });

    reveal({ y: 24, duration: 1.1 });

    gsap.utils.toArray('.t-keraton .kr-band').forEach((el) => {
        gsap.fromTo(el, { scaleX: 0 }, { scaleX: 1, duration: 1.2, ease: 'power3.out', scrollTrigger: { trigger: el, start: 'top 90%', once: true } });
    });
}
