@php $idr = fn ($n) => 'Rp'.number_format($n, 0, ',', '.'); @endphp
<div>
    <x-invitation-tabs :invitation="$invitation" active="checkout" />

    @if (! $gateway->usesSimulator())
        @push('scripts')
            <script src="{{ $gateway->snapJsUrl() }}" data-client-key="{{ $gateway->clientKey() }}" async></script>
        @endpush
    @endif

    <div class="mx-auto grid max-w-7xl gap-8 px-4 py-6 sm:px-6 lg:grid-cols-[minmax(0,1fr)_360px] lg:px-8"
         x-data
         @snap-pay.window="
            const { token, orderUrl } = $event.detail;
            if (!window.snap) { window.location = orderUrl; return; }
            window.snap.pay(token, {
                onSuccess: () => window.location = orderUrl,
                onPending: () => window.location = orderUrl,
                onError: () => window.location = orderUrl,
                onClose: () => window.location = orderUrl,
            });
         ">
        <div>
            @if ($invitation->hasActivePlan())
                <div class="mb-6 rounded-xl bg-emerald-50 p-4 text-sm text-emerald-900 ring-1 ring-emerald-200">
                    Paket <strong>{{ $invitation->plan->name }}</strong> aktif hingga {{ $invitation->active_until->translatedFormat('d F Y') }}. Pembelian baru akan memperpanjang masa aktif.
                </div>
            @endif

            <h2 class="text-lg font-semibold">Pilih paket</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                @foreach ($plans as $p)
                    <button type="button" wire:click="selectPlan('{{ $p->slug }}')" wire:key="plan-{{ $p->slug }}" aria-pressed="{{ $planSlug === $p->slug ? 'true' : 'false' }}"
                            @class(['rounded-2xl bg-white p-5 text-left shadow-sm ring-2 transition', 'ring-rose-500' => $planSlug === $p->slug, 'ring-stone-200 hover:ring-stone-300' => $planSlug !== $p->slug])>
                        <div class="flex items-center justify-between">
                            <span class="text-lg font-bold">{{ $p->name }}</span>
                            @if ($planSlug === $p->slug)<span class="rounded-full bg-rose-600 px-2 py-0.5 text-xs font-semibold text-white">Dipilih</span>@endif
                        </div>
                        <p class="text-sm text-stone-500">{{ $p->tagline }}</p>
                        <p class="mt-3 text-2xl font-extrabold">{{ $p->formattedPrice() }}</p>
                        <p class="text-xs text-stone-500">aktif {{ $p->duration_days }} hari</p>
                        <ul class="mt-4 space-y-1.5 text-sm">
                            <li>&#10003; Maks. {{ number_format($p->feature('max_guests')) }} tamu</li>
                            <li>&#10003; Maks. {{ $p->feature('max_photos') }} foto galeri</li>
                            <li>{!! $p->feature('music') ? '&#10003;' : '<span class="text-stone-400">&#10007;</span>' !!} Musik latar</li>
                            <li>{!! $p->feature('envelope') ? '&#10003;' : '<span class="text-stone-400">&#10007;</span>' !!} Amplop digital</li>
                            <li>{!! $p->feature('premium_templates') ? '&#10003;' : '<span class="text-stone-400">&#10007;</span>' !!} Template premium</li>
                            <li>{!! $p->feature('remove_branding') ? '&#10003;' : '<span class="text-stone-400">&#10007;</span>' !!} Tanpa branding</li>
                        </ul>
                    </button>
                @endforeach
            </div>

            @if ($orders->isNotEmpty())
                <h2 class="mt-10 text-lg font-semibold">Riwayat transaksi</h2>
                <div class="mt-3 overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-stone-200">
                    <table class="min-w-full text-sm">
                        <thead class="bg-stone-50 text-left text-xs uppercase text-stone-500"><tr><th class="px-4 py-2">No. order</th><th class="px-4 py-2">Paket</th><th class="px-4 py-2">Total</th><th class="px-4 py-2">Status</th><th></th></tr></thead>
                        <tbody class="divide-y divide-stone-100">
                            @foreach ($orders as $o)
                                <tr wire:key="o-{{ $o->id }}">
                                    <td class="px-4 py-2 font-mono text-xs">{{ $o->number }}</td>
                                    <td class="px-4 py-2">{{ $o->plan->name }}</td>
                                    <td class="px-4 py-2">{{ $o->formattedTotal() }}</td>
                                    <td class="px-4 py-2"><span @class(['rounded-full px-2 py-0.5 text-xs font-semibold', 'bg-emerald-100 text-emerald-800' => $o->isPaid(), 'bg-amber-100 text-amber-800' => $o->isPending(), 'bg-stone-100 text-stone-600' => ! $o->isPaid() && ! $o->isPending()])>{{ $o->statusLabel() }}</span></td>
                                    <td class="px-4 py-2 text-right"><a href="{{ route('orders.show', $o) }}" class="text-xs font-semibold text-rose-700 hover:underline">Detail</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <aside class="space-y-4 lg:sticky lg:top-20 lg:self-start">
            <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
                <h2 class="font-semibold">Ringkasan</h2>
                @if ($plan)
                    <dl class="mt-4 space-y-2 text-sm">
                        <div class="flex justify-between"><dt>Paket {{ $plan->name }}</dt><dd>{{ $idr($plan->price) }}</dd></div>
                        @if ($discount)
                            <div class="flex justify-between text-emerald-700"><dt>Voucher {{ $appliedVoucher['code'] }}</dt><dd>&minus;{{ $idr($discount) }}</dd></div>
                        @endif
                        <div class="flex justify-between border-t border-stone-100 pt-2 text-base font-bold"><dt>Total</dt><dd>{{ $idr($plan->price - $discount) }}</dd></div>
                    </dl>

                    <form wire:submit="applyVoucher" class="mt-4">
                        <label for="voucher" class="mb-1 block text-sm font-medium">Kode voucher</label>
                        <div class="flex gap-2">
                            <input id="voucher" wire:model="voucherCode" class="min-w-0 flex-1 rounded-lg border-stone-300 text-sm uppercase" placeholder="HEMAT20" maxlength="40" autocomplete="off">
                            @if ($appliedVoucher)
                                <button type="button" wire:click="removeVoucher" class="rounded-lg px-3 text-sm ring-1 ring-stone-200">Hapus</button>
                            @else
                                <button class="rounded-lg bg-stone-900 px-3 text-sm font-semibold text-white">Pakai</button>
                            @endif
                        </div>
                        @error('voucherCode') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        @if ($appliedVoucher) <p class="mt-1 text-xs text-emerald-700">Voucher diterapkan.</p> @endif
                    </form>

                    @if ($conflicts)
                        <ul class="mt-4 space-y-1 rounded-lg bg-amber-50 p-3 text-xs text-amber-900">
                            @foreach ($conflicts as $c)<li>&bull; {{ $c }}</li>@endforeach
                        </ul>
                    @endif
                    @error('plan')
                        <p class="mt-3 rounded-lg bg-red-50 p-3 text-xs text-red-700">{{ $message }}</p>
                    @enderror

                    @if ($conflicts)
                        <button wire:key="pay-blocked" type="button" disabled
                                class="mt-5 w-full cursor-not-allowed rounded-xl bg-rose-600 px-4 py-3 font-semibold text-white opacity-50 shadow">
                            Bayar {{ $idr($plan->price - $discount) }}
                        </button>
                    @else
                        <button wire:key="pay-ready" type="button" wire:click="pay" wire:loading.attr="disabled" wire:target="pay"
                                class="mt-5 w-full rounded-xl bg-rose-600 px-4 py-3 font-semibold text-white shadow hover:bg-rose-700 disabled:cursor-not-allowed disabled:opacity-50">
                            <span wire:loading.remove wire:target="pay">Bayar {{ $idr($plan->price - $discount) }}</span>
                            <span wire:loading wire:target="pay">Memproses…</span>
                        </button>
                    @endif
                    <p class="mt-3 text-center text-xs text-stone-500">QRIS &middot; Virtual Account &middot; GoPay / ShopeePay &mdash; via Midtrans{{ $gateway->usesSimulator() ? ' (simulator lokal)' : ' Sandbox' }}</p>
                @else
                    <p class="mt-3 text-sm text-stone-500">Pilih paket.</p>
                @endif
            </div>
        </aside>
    </div>
</div>
