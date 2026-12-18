@props(['inv', 'class' => ''])
@php
    $accounts = collect($inv->d('envelope.accounts', []))->filter(fn ($a) => ! empty($a['number']));
    $qris = $inv->mediaUrl($inv->d('envelope.qris'));
    $address = $inv->d('envelope.address');
@endphp
@if ($inv->sectionEnabled('envelope') && ($accounts->isNotEmpty() || $qris || $address))
    <section id="envelope" class="inv-section {{ $class }}">
        <h2 class="inv-heading" data-animate="fade-up">Amplop Digital</h2>
        <p class="inv-sub" data-animate="fade-up">{{ $inv->d('envelope.intro') ?: 'Doa restu Anda merupakan karunia yang sangat berarti. Namun jika ingin memberikan tanda kasih, dapat melalui:' }}</p>
        @foreach ($accounts as $account)
            <div class="inv-card inv-account" data-animate="fade-up" x-data="{ copied: false }">
                <div>
                    <small>{{ $account['bank'] ?? '' }}</small>
                    <b>{{ $account['number'] }}</b>
                    <small>a.n. {{ $account['holder'] ?? '' }}</small>
                </div>
                <button type="button" class="inv-btn inv-btn--sm js-only"
                        @click="navigator.clipboard.writeText(@js(preg_replace('/\s+/', '', $account['number']))).then(() => { copied = true; setTimeout(() => copied = false, 2000) })">
                    <span x-text="copied ? 'Tersalin ✓' : 'Salin'">Salin</span>
                </button>
            </div>
        @endforeach
        @if ($qris)
            <div class="inv-card" data-animate="fade-up">
                <small>Scan QRIS</small>
                <img class="inv-qris" src="{{ $qris }}" alt="QRIS untuk amplop digital" width="220" height="220" loading="lazy" decoding="async">
            </div>
        @endif
        @if ($address)
            <div class="inv-card" data-animate="fade-up">
                <small>Kirim kado ke alamat</small>
                <p style="margin:.4rem 0 0">{{ $address }}</p>
            </div>
        @endif
    </section>
@endif
