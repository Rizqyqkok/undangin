<div class="mx-auto max-w-xl px-4 py-10 sm:py-14" @if ($order->isPending()) wire:poll.3s="refreshStatus" @endif>
    @if (! $gateway->usesSimulator() && $order->isPending() && $order->snap_token)
        @push('scripts')
            <script src="{{ $gateway->snapJsUrl() }}" data-client-key="{{ $gateway->clientKey() }}" async></script>
        @endpush
    @endif

    <div class="card-atelier p-7 text-center sm:p-9">
        @if ($order->isPaid())
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-emerald-50 text-2xl text-emerald-700 ring-1 ring-emerald-200" aria-hidden="true">&#10003;</div>
            <h1 class="mt-4 font-serif text-3xl font-medium text-ink">Pembayaran berhasil</h1>
            <p class="mt-2 text-sm text-taupe">Paket <strong class="text-ink">{{ $order->plan->name }}</strong> aktif hingga {{ $order->invitation->active_until?->translatedFormat('d F Y') }}.</p>
            <a href="{{ route('invitations.publish', $order->invitation) }}" class="btn-wine mt-6">Publikasikan Undangan &rarr;</a>
        @elseif ($order->isPending())
            <div class="mx-auto h-11 w-11 animate-spin rounded-full border-2 border-linen border-t-wine" aria-hidden="true"></div>
            <h1 class="mt-4 font-serif text-3xl font-medium text-ink">Menunggu pembayaran</h1>
            <p class="mt-2 text-sm text-taupe">Halaman ini diperbarui otomatis begitu pembayaran terkonfirmasi.</p>
            @if ($order->snap_token && ! $gateway->usesSimulator())
                <button type="button" x-data @click="window.snap && window.snap.pay(@js($order->snap_token))" class="btn-wine mt-6">Lanjutkan Pembayaran</button>
            @elseif ($order->snap_redirect_url)
                <a href="{{ $order->snap_redirect_url }}" class="btn-wine mt-6">Lanjutkan Pembayaran</a>
            @endif
        @else
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-red-50 text-2xl text-red-700 ring-1 ring-red-200" aria-hidden="true">!</div>
            <h1 class="mt-4 font-serif text-3xl font-medium text-ink">Pembayaran {{ strtolower($order->statusLabel()) }}</h1>
            <p class="mt-2 text-sm text-taupe">Silakan buat transaksi baru untuk mengaktifkan paket.</p>
            <a href="{{ route('invitations.checkout', $order->invitation) }}" class="btn-ink mt-6">Coba Lagi</a>
        @endif

        <dl class="mt-8 space-y-2.5 border-t border-ink/[0.08] pt-6 text-left text-sm">
            <div class="flex justify-between"><dt class="text-taupe">No. order</dt><dd class="font-mono text-xs text-ink">{{ $order->number }}</dd></div>
            <div class="flex justify-between"><dt class="text-taupe">Undangan</dt><dd class="font-medium text-ink">{{ $order->invitation->displayTitle() }}</dd></div>
            <div class="flex justify-between"><dt class="text-taupe">Paket</dt><dd class="text-ink">{{ $order->plan->name }}</dd></div>
            @if ($order->discount)
                <div class="flex justify-between text-emerald-700"><dt>Diskon</dt><dd class="tabular-nums">&minus;Rp{{ number_format($order->discount, 0, ',', '.') }}</dd></div>
            @endif
            <div class="flex justify-between font-semibold text-ink"><dt>Total</dt><dd class="tabular-nums">{{ $order->formattedTotal() }}</dd></div>
            <div class="flex justify-between"><dt class="text-taupe">Status</dt><dd class="text-ink">{{ $order->statusLabel() }}</dd></div>
            @if ($order->payment_type)
                <div class="flex justify-between"><dt class="text-taupe">Metode</dt><dd class="text-ink">{{ strtoupper(str_replace('_', ' ', $order->payment_type)) }}</dd></div>
            @endif
        </dl>
    </div>
    <p class="mt-6 text-center text-sm"><a href="{{ route('dashboard') }}" class="text-taupe hover:text-ink">&larr; Kembali ke Undangan Saya</a></p>
</div>
