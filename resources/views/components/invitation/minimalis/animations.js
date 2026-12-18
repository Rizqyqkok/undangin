// Minimalis animations: restrained line draws and soft fades.
export default function ({ gsap, reveal }) {
    gsap.fromTo('.t-minimalis [data-line]', { scaleY: 0 }, { scaleY: 1, duration: 1.4, ease: 'power2.inOut', stagger: 0.2 });
    reveal({ y: 16, duration: 0.9, ease: 'power2.out' });
}
