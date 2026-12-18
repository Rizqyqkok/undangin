<div class="mx-auto max-w-xl px-4 py-12" @if ($order->isPending()) wire:poll.3s="refreshStatus" @endif>
    @if (! $gateway->usesSimulator() && $order->isPending() && $order->snap_token)
        @push('scripts')
            <script src="{{ $gateway->snapJsUrl() }}" data-client-key="{{ $gateway->clientKey() }}" async></script>
        @endpush
    @endif

    <div class="rounded-3xl bg-white p-8 text-center shadow-sm ring-1 ring-stone-200">
        @if ($order->isPaid())
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100 text-3xl text-emerald-700" aria-hidden="true">&#10003;</div>
            <h1 class="mt-4 text-2xl font-bold">Pembayaran berhasil</h1>
            <p class="mt-2 text-stone-600">Paket <strong>{{ $order->plan->name }}</strong> sudah aktif hingga {{ $order->invitation->active_until?->translatedFormat('d F Y') }}.</p>
            <a href="{{ route('invitations.publish', $order->invitation) }}" class="mt-6 inline-block rounded-full bg-rose-600 px-6 py-3 font-semibold text-white hover:bg-rose-700">Publikasikan undangan &rarr;</a>
        @elseif ($order->isPending())
            <div class="mx-auto h-12 w-12 animate-spin rounded-full border-4 border-amber-200 border-t-amber-500" aria-hidden="true"></div>
            <h1 class="mt-4 text-2xl font-bold">Menunggu pembayaran</h1>
            <p class="mt-2 text-stone-600">Halaman ini akan diperbarui otomatis setelah pembayaran terkonfirmasi.</p>
            @if ($order->snap_token && ! $gateway->usesSimulator())
                <button type="button" x-data @click="window.snap && window.snap.pay(@js($order->snap_token))" class="mt-6 rounded-full bg-rose-600 px-6 py-3 font-semibold text-white">Lanjutkan pembayaran</button>
            @elseif ($order->snap_redirect_url)
                <a href="{{ $order->snap_redirect_url }}" class="mt-6 inline-block rounded-full bg-rose-600 px-6 py-3 font-semibold text-white">Lanjutkan pembayaran</a>
            @endif
        @else
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-red-100 text-3xl text-red-600" aria-hidden="true">!</div>
            <h1 class="mt-4 text-2xl font-bold">Pembayaran {{ strtolower($order->statusLabel()) }}</h1>
            <p class="mt-2 text-stone-600">Silakan buat transaksi baru.</p>
            <a href="{{ route('invitations.checkout', $order->invitation) }}" class="mt-6 inline-block rounded-full bg-stone-900 px-6 py-3 font-semibold text-white">Coba lagi</a>
        @endif

        <dl class="mt-8 space-y-2 border-t border-stone-100 pt-6 text-left text-sm">
            <div class="flex justify-between"><dt class="text-stone-500">No. order</dt><dd class="font-mono">{{ $order->number }}</dd></div>
            <div class="flex justify-between"><dt class="text-stone-500">Undangan</dt><dd>{{ $order->invitation->displayTitle() }}</dd></div>
            <div class="flex justify-between"><dt class="text-stone-500">Paket</dt><dd>{{ $order->plan->name }}</dd></div>
            @if ($order->discount)
                <div class="flex justify-between"><dt class="text-stone-500">Diskon</dt><dd>&minus;Rp{{ number_format($order->discount, 0, ',', '.') }}</dd></div>
            @endif
            <div class="flex justify-between font-semibold"><dt>Total</dt><dd>{{ $order->formattedTotal() }}</dd></div>
            <div class="flex justify-between"><dt class="text-stone-500">Status</dt><dd>{{ $order->statusLabel() }}</dd></div>
            @if ($order->payment_type)
                <div class="flex justify-between"><dt class="text-stone-500">Metode</dt><dd>{{ strtoupper(str_replace('_', ' ', $order->payment_type)) }}</dd></div>
            @endif
        </dl>
    </div>
    <p class="mt-6 text-center text-sm"><a href="{{ route('dashboard') }}" class="text-stone-500 hover:text-stone-800">&larr; Kembali ke dashboard</a></p>
</div>
