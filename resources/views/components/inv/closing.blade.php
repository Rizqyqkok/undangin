@props(['inv', 'ctx'])
<section class="inv-section" data-animate="fade-up">
    <p class="inv-sub" style="margin-bottom:1rem">{{ $inv->d('closing.text') ?: 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.' }}</p>
    <p class="inv-script">{{ $inv->displayTitle() }}</p>
</section>
<footer class="inv-footer">
    @if (! ($inv->feature('remove_branding') ?? false))
        Dibuat dengan &hearts; di <a href="{{ url('/') }}" rel="noopener">{{ config('app.name') }}</a>
    @else
        &copy; {{ now()->year }} {{ $inv->displayTitle() }}
    @endif
</footer>
