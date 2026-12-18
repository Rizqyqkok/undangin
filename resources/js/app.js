import './bootstrap';

// Alpine.js is bundled and started by Livewire 3 (@livewireScripts) — do not start a second copy here.

// Copy-to-clipboard helper used across the dashboard: <button x-data @click="$copy('text')">
document.addEventListener('alpine:init', () => {
    window.Alpine.magic('copy', () => async (text) => {
        try {
            await navigator.clipboard.writeText(text);
        } catch {
            const ta = Object.assign(document.createElement('textarea'), { value: text });
            document.body.append(ta);
            ta.select();
            document.execCommand('copy');
            ta.remove();
        }
        window.dispatchEvent(new CustomEvent('toast', { detail: 'Tersalin ke clipboard' }));
    });
});
