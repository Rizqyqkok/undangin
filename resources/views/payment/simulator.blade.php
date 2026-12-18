<x-app-layout>
    <div class="mx-auto max-w-lg px-4 py-10 sm:py-14" x-data="{
        busy: false,
        log: [],
        async send(payload) {
            const res = await fetch(@js(route('webhooks.midtrans')), {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
                body: JSON.stringify(payload),
            });
            const body = await res.json().catch(() => ({}));
            this.log.push(`${payload.transaction_status} → HTTP ${res.status} (${body.result ?? '?'})`);
            return res.ok;
        },
        async run(steps) {
            this.busy = true;
            for (const p of steps) { await this.send(p); }
            setTimeout(() => window.location = @js(route('orders.show', $order)), 700);
        },
    }">
        <div class="card-atelier overflow-hidden">
            <div class="bg-ink px-6 py-5 text-paper">
                <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-gold-foil">Midtrans Snap · Simulator lokal</p>
                <p class="mt-1.5 font-serif text-3xl font-semibold tabular-nums">{{ $order->formattedTotal() }}</p>
                <p class="mt-0.5 text-xs text-paper/70">Order {{ $order->number }} &middot; Paket {{ $order->plan->name }}</p>
            </div>
            <div class="space-y-3 p-6">
                <p class="rounded-xl bg-gold-soft p-3 text-xs leading-relaxed text-ink ring-1 ring-gold/30">
                    Mode simulator aktif (<code>MIDTRANS_SIMULATOR=true</code>, non-production). Tombol di bawah mengirim webhook bertanda tangan
                    <code>SHA512</code> ke <code>/webhooks/midtrans</code>.
                </p>
                @foreach ($scenarios as $key => $s)
                    <button type="button" :disabled="busy" @click="run([@js($s['pending']), @js($s['success'])])"
                            class="flex min-h-[48px] w-full items-center justify-between rounded-xl bg-paper px-4 py-3 text-left text-sm font-semibold text-ink ring-1 ring-ink/10 transition hover:bg-linen disabled:opacity-50"
                            data-scenario="{{ $key }}">
                        <span>Bayar dengan {{ $s['label'] }}</span><span class="text-xs text-emerald-700">berhasil &rarr;</span>
                    </button>
                @endforeach
                <div class="grid grid-cols-2 gap-3 pt-2">
                    <button type="button" :disabled="busy" @click="run([@js($failure)])" class="min-h-[42px] rounded-full px-4 text-xs font-semibold text-red-700 ring-1 ring-red-200 hover:bg-red-50">Simulasikan gagal</button>
                    <button type="button" :disabled="busy" @click="run([@js($expire)])" class="min-h-[42px] rounded-full px-4 text-xs font-semibold text-taupe ring-1 ring-ink/15 hover:bg-paper">Simulasikan kedaluwarsa</button>
                </div>
                <ul class="space-y-1 font-mono text-xs text-taupe" aria-live="polite">
                    <template x-for="line in log"><li x-text="line"></li></template>
                </ul>
            </div>
        </div>
        <p class="mt-5 text-center text-sm"><a href="{{ route('orders.show', $order) }}" class="text-taupe hover:text-ink">&larr; Batal &amp; kembali</a></p>
    </div>
</x-app-layout>
