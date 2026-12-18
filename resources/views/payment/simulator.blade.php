<x-app-layout>
    <div class="mx-auto max-w-lg px-4 py-12" x-data="{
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
        <div class="overflow-hidden rounded-3xl bg-white shadow-xl ring-1 ring-stone-200">
            <div class="bg-[#002855] px-6 py-4 text-white">
                <p class="text-xs uppercase tracking-widest opacity-70">Midtrans Snap · Simulator lokal</p>
                <p class="mt-1 text-2xl font-bold">{{ $order->formattedTotal() }}</p>
                <p class="text-xs opacity-70">Order {{ $order->number }} · Paket {{ $order->plan->name }}</p>
            </div>
            <div class="space-y-3 p-6">
                <p class="rounded-lg bg-amber-50 p-3 text-xs text-amber-900">
                    Mode simulator aktif (<code>MIDTRANS_SIMULATOR=true</code>, non-production). Tombol di bawah mengirim notifikasi berformat Midtrans
                    yang ditandatangani <code>SHA512(order_id+status_code+gross_amount+server_key)</code> ke <code>/webhooks/midtrans</code>.
                </p>
                @foreach ($scenarios as $key => $s)
                    <button type="button" :disabled="busy" @click="run([@js($s['pending']), @js($s['success'])])"
                            class="flex w-full items-center justify-between rounded-xl px-4 py-3 text-left font-semibold ring-1 ring-stone-200 hover:bg-stone-50 disabled:opacity-50"
                            data-scenario="{{ $key }}">
                        <span>Bayar dengan {{ $s['label'] }}</span><span class="text-xs text-emerald-700">berhasil &rarr;</span>
                    </button>
                @endforeach
                <div class="grid grid-cols-2 gap-3 pt-2">
                    <button type="button" :disabled="busy" @click="run([@js($failure)])" class="rounded-xl px-4 py-2 text-sm font-semibold text-red-700 ring-1 ring-red-200 hover:bg-red-50">Simulasikan gagal</button>
                    <button type="button" :disabled="busy" @click="run([@js($expire)])" class="rounded-xl px-4 py-2 text-sm font-semibold text-stone-700 ring-1 ring-stone-200 hover:bg-stone-50">Simulasikan kedaluwarsa</button>
                </div>
                <ul class="space-y-1 font-mono text-xs text-stone-600" aria-live="polite">
                    <template x-for="line in log"><li x-text="line"></li></template>
                </ul>
            </div>
        </div>
        <p class="mt-4 text-center text-sm"><a href="{{ route('orders.show', $order) }}" class="text-stone-500 hover:text-stone-800">Batal &amp; kembali</a></p>
    </div>
</x-app-layout>
