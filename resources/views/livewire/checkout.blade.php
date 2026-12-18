@php $idr = fn ($n) => 'Rp'.number_format($n, 0, ',', '.'); @endphp
<div>
    <x-invitation-tabs :invitation="$invitation" active="checkout" />

    @if (! $gateway->usesSimulator())
        @push('scripts')
            <script src="{{ $gateway->snapJsUrl() }}" data-client-key="{{ $gateway->clientKey() }}" async></script>
        @endpush
    @endif

    <div class="mx-auto grid max-w-7xl gap-8 px-4 py-6 sm:px-6 lg:grid-cols-[minmax(0,1fr)_370px] lg:px-8"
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
                <div class="mb-6 rounded-2xl bg-emerald-50 p-4 text-sm text-emerald-900 ring-1 ring-emerald-200">
                    Paket <strong>{{ $invitation->plan->name }}</strong> aktif hingga {{ $invitation->active_until->translatedFormat('d F Y') }}. Pembelian baru akan memperpanjang masa aktif.
                </div>
            @endif

            <h2 class="font-serif text-2xl font-medium text-ink">Pilih paket</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                @foreach ($plans as $p)
                    @php $selected = $planSlug === $p->slug; @endphp
                    <button type="button" wire:click="selectPlan('{{ $p->slug }}')" wire:key="plan-{{ $p->slug }}" aria-pressed="{{ $selected ? 'true' : 'false' }}"
                            @class([
                                'flex flex-col rounded-2xl bg-white p-5 text-left transition sm:p-6',
                                'ring-2 ring-wine shadow-sm' => $selected,
                                'ring-1 ring-ink/10 hover:ring-ink/25' => ! $selected,
                            ])>
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-serif text-2xl font-semibold text-ink">{{ $p->name }}</span>
                            @if ($selected)
                                <span class="rounded-full bg-wine px-2.5 py-0.5 text-[11px] font-semibold text-white">Dipilih</span>
                            @elseif ($p->feature('premium_templates'))
                                <span class="badge-premium !text-[10px]">Terlengkap</span>
                            @endif
                        </div>
                        <p class="mt-1 text-xs text-taupe">{{ $p->tagline }}</p>
                        <div class="mt-4 flex items-baseline gap-1.5">
                            <span class="font-serif text-3xl font-semibold tabular-nums text-ink">{{ $p->formattedPrice() }}</span>
                            <span class="text-xs text-taupe-light">/ {{ $p->duration_days }} hari</span>
                        </div>
                        <ul class="mt-5 space-y-2 border-t border-ink/[0.07] pt-4 text-sm text-ink-soft">
                            <li>&#10003; Maks. {{ number_format($p->feature('max_guests')) }} tamu</li>
                            <li>&#10003; Maks. {{ $p->feature('max_photos') }} foto galeri</li>
                            <li @class(['text-taupe-light' => ! $p->feature('music')])>{{ $p->feature('music') ? '✓' : '—' }} Musik latar</li>
                            <li @class(['text-taupe-light' => ! $p->feature('envelope')])>{{ $p->feature('envelope') ? '✓' : '—' }} Amplop digital</li>
                            <li @class(['text-taupe-light' => ! $p->feature('premium_templates')])>{{ $p->feature('premium_templates') ? '✓' : '—' }} Template premium</li>
                            <li @class(['text-taupe-light' => ! $p->feature('remove_branding')])>{{ $p->feature('remove_branding') ? '✓' : '—' }} Tanpa branding</li>
                        </ul>
                    </button>
                @endforeach
            </div>

            @if ($orders->isNotEmpty())
                <h2 class="mt-10 font-serif text-2xl font-medium text-ink">Riwayat transaksi</h2>
                <div class="card-atelier mt-3 overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-paper text-left text-[11px] font-semibold uppercase tracking-[0.14em] text-taupe">
                            <tr><th class="px-4 py-3">No. order</th><th class="px-4 py-3">Paket</th><th class="px-4 py-3">Total</th><th class="px-4 py-3">Status</th><th></th></tr>
                        </thead>
                        <tbody class="divide-y divide-ink/[0.06]">
                            @foreach ($orders as $o)
                                <tr wire:key="o-{{ $o->id }}">
                                    <td class="px-4 py-3 font-mono text-xs text-ink">{{ $o->number }}</td>
                                    <td class="px-4 py-3">{{ $o->plan->name }}</td>
                                    <td class="px-4 py-3 tabular-nums font-medium">{{ $o->formattedTotal() }}</td>
                                    <td class="px-4 py-3"><span @class(['rounded-full px-2.5 py-0.5 text-[11px] font-semibold', 'bg-emerald-50 text-emerald-800 ring-1 ring-emerald-200' => $o->isPaid(), 'bg-amber-50 text-amber-800 ring-1 ring-amber-200' => $o->isPending(), 'bg-linen text-taupe' => ! $o->isPaid() && ! $o->isPending()])>{{ $o->statusLabel() }}</span></td>
                                    <td class="px-4 py-3 text-right"><a href="{{ route('orders.show', $o) }}" class="text-xs font-semibold text-wine hover:underline">Detail</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <aside class="space-y-4 lg:sticky lg:top-20 lg:self-start">
            <div class="card-atelier p-5 sm:p-6">
                <h2 class="font-serif text-2xl font-medium text-ink">Ringkasan</h2>
                @if ($plan)
                    <dl class="mt-4 space-y-2.5 text-sm">
                        <div class="flex justify-between text-ink-soft"><dt>Paket {{ $plan->name }}</dt><dd class="tabular-nums">{{ $idr($plan->price) }}</dd></div>
                        @if ($discount)
                            <div class="flex justify-between text-emerald-700"><dt>Voucher {{ $appliedVoucher['code'] }}</dt><dd class="tabular-nums">&minus;{{ $idr($discount) }}</dd></div>
                        @endif
                        <div class="flex justify-between border-t border-ink/[0.08] pt-3 text-base font-bold text-ink"><dt>Total</dt><dd class="tabular-nums">{{ $idr($plan->price - $discount) }}</dd></div>
                    </dl>

                    <form wire:submit="applyVoucher" class="mt-5">
                        <label for="voucher" class="mb-1.5 block text-xs font-semibold tracking-wide text-ink-soft">Kode voucher</label>
                        <div class="flex gap-2">
                            <input id="voucher" wire:model="voucherCode" class="input-atelier flex-1 uppercase" placeholder="HEMAT20" maxlength="40" autocomplete="off">
                            @if ($appliedVoucher)
                                <button type="button" wire:click="removeVoucher" class="btn-outline !min-h-[40px] !px-4 !text-xs">Hapus</button>
                            @else
                                <button class="btn-ink !min-h-[40px] !px-4 !text-xs">Pakai</button>
                            @endif
                        </div>
                        @error('voucherCode') <p class="mt-1.5 text-xs text-red-700">{{ $message }}</p> @enderror
                        @if ($appliedVoucher) <p class="mt-1.5 text-xs font-medium text-emerald-700">Voucher berhasil diterapkan.</p> @endif
                    </form>

                    @if ($conflicts)
                        <ul class="mt-4 space-y-1 rounded-xl bg-gold-soft p-3 text-xs text-ink ring-1 ring-gold/30">
                            @foreach ($conflicts as $c)<li>&bull; {{ $c }}</li>@endforeach
                        </ul>
                    @endif
                    @error('plan')
                        <p class="mt-3 rounded-xl bg-red-50 p-3 text-xs text-red-700 ring-1 ring-red-200">{{ $message }}</p>
                    @enderror

                    @if ($conflicts)
                        <button wire:key="pay-blocked" type="button" disabled class="btn-wine mt-5 w-full">
                            Bayar {{ $idr($plan->price - $discount) }}
                        </button>
                    @else
                        <button wire:key="pay-ready" type="button" wire:click="pay" wire:loading.attr="disabled" wire:target="pay" class="btn-wine mt-5 w-full">
                            <span wire:loading.remove wire:target="pay">Bayar {{ $idr($plan->price - $discount) }}</span>
                            <span wire:loading wire:target="pay">Memproses…</span>
                        </button>
                    @endif
                    <p class="mt-3 text-center text-[11px] leading-relaxed text-taupe-light">QRIS &middot; Virtual Account &middot; GoPay / ShopeePay &mdash; via Midtrans{{ $gateway->usesSimulator() ? ' (simulator lokal)' : ' Sandbox' }}</p>
                @else
                    <p class="mt-3 text-sm text-taupe">Pilih paket di sebelah kiri.</p>
                @endif
            </div>
        </aside>
    </div>
</div>
