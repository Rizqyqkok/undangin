<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>RSVP &amp; Ucapan · {{ $inv->displayTitle() }}</title>
    @vite(['resources/css/invitation.css'])
    <style>{!! app(\App\Support\InvitationRenderer::class)->themeCss($inv->template) !!}</style>
</head>
{{-- No-JavaScript fallback: classic server-side forms with session CSRF tokens. --}}
<body class="t-{{ $inv->template->component }}">
<div class="inv-app">
    <section class="inv-section">
        <p class="inv-eyebrow">RSVP &amp; Ucapan</p>
        <h1 class="inv-names">{{ $inv->displayTitle() }}</h1>
        <p><a href="{{ $inv->publicUrl($guest) }}">&larr; Kembali ke undangan</a></p>
        @if (session('status'))
            <p class="inv-alert" role="status">{{ session('status') }}</p>
        @endif
        @if ($errors->any())
            <div class="inv-alert inv-alert--error" role="alert">
                @foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach
            </div>
        @endif
    </section>

    @if ($inv->sectionEnabled('rsvp'))
        <section class="inv-section inv-section--alt">
            <h2 class="inv-heading">Konfirmasi Kehadiran</h2>
            <form class="inv-card inv-form" method="POST" action="{{ route('invitation.rsvp', $inv->slug) }}">
                @csrf
                <input type="hidden" name="to" value="{{ $guest?->token }}">
                <div class="inv-hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                <div><label class="inv-label" for="n1">Nama</label><input id="n1" class="inv-input" name="name" value="{{ old('name', $guest?->name) }}" required maxlength="80"></div>
                <fieldset style="border:0;padding:0;margin:0"><legend class="inv-label">Kehadiran</legend>
                    <div class="inv-radios">
                        @foreach (\App\Models\Rsvp::ATTENDANCE as $v => $l)
                            <label><input type="radio" name="attendance" value="{{ $v }}" @checked(old('attendance', 'yes') === $v)> {{ $l }}</label>
                        @endforeach
                    </div>
                </fieldset>
                <div><label class="inv-label" for="p1">Jumlah tamu (jika hadir)</label>
                    <select id="p1" class="inv-input" name="pax">@for ($i = 1; $i <= 5; $i++)<option value="{{ $i }}">{{ $i }} orang</option>@endfor</select>
                </div>
                <button class="inv-btn" type="submit">Kirim Konfirmasi</button>
            </form>
        </section>
    @endif

    @if ($inv->sectionEnabled('wishes'))
        <section class="inv-section">
            <h2 class="inv-heading">Ucapan &amp; Doa</h2>
            <form class="inv-card inv-form" method="POST" action="{{ route('invitation.wishes.store', $inv->slug) }}">
                @csrf
                <input type="hidden" name="to" value="{{ $guest?->token }}">
                <div class="inv-hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                <div><label class="inv-label" for="n2">Nama</label><input id="n2" class="inv-input" name="name" value="{{ old('name', $guest?->name) }}" required maxlength="80"></div>
                <div><label class="inv-label" for="m2">Ucapan</label><textarea id="m2" class="inv-input" name="message" required maxlength="500">{{ old('message') }}</textarea></div>
                <button class="inv-btn" type="submit">Kirim Ucapan</button>
            </form>
        </section>
    @endif
</div>
</body>
</html>
