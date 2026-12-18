<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InvitationExportController extends Controller
{
    /** CSV of all RSVPs (owner only). */
    public function rsvps(Invitation $invitation): StreamedResponse
    {
        Gate::authorize('view', $invitation);
        $filename = 'rsvp-'.($invitation->slug ?: $invitation->id).'-'.now()->format('Ymd').'.csv';

        return response()->streamDownload(function () use ($invitation) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM for Excel
            fputcsv($out, ['Nama', 'Kehadiran', 'Jumlah', 'Catatan', 'Tamu terdaftar', 'Kategori', 'Waktu']);
            $invitation->rsvps()->with('guest')->latest()->chunk(500, function ($rows) use ($out) {
                foreach ($rows as $r) {
                    fputcsv($out, array_map([self::class, 'csvSafe'], [
                        $r->name,
                        \App\Models\Rsvp::ATTENDANCE[$r->attendance] ?? $r->attendance,
                        $r->pax,
                        $r->note,
                        $r->guest ? 'Ya' : 'Tidak',
                        $r->guest?->category,
                        $r->updated_at->format('Y-m-d H:i'),
                    ]));
                }
            });
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=utf-8']);
    }

    /** Downloadable CSV template for guest import. */
    public function guestTemplate(): StreamedResponse
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['nama', 'telepon', 'kategori']);
            fputcsv($out, ['Budi Santoso', '081234567890', 'Keluarga']);
            fputcsv($out, ['Siti Aminah', '6285712345678', 'Teman Kantor']);
            fputcsv($out, ['Pak RT & Keluarga', '', 'Tetangga']);
            fclose($out);
        }, 'template-daftar-tamu.csv', ['Content-Type' => 'text/csv; charset=utf-8']);
    }

    /** QR code (SVG) for the public link. */
    public function qr(Invitation $invitation)
    {
        Gate::authorize('view', $invitation);
        abort_unless($invitation->slug, 404);

        $writer = new Writer(new ImageRenderer(new RendererStyle(320, 2), new SvgImageBackEnd));
        $svg = $writer->writeString($invitation->publicUrl());

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'private, max-age=300',
            'Content-Disposition' => request()->boolean('download') ? 'attachment; filename="qr-'.$invitation->slug.'.svg"' : 'inline',
        ]);
    }

    /** Prevent CSV/formula injection when opened in spreadsheets. */
    public static function csvSafe(mixed $value): mixed
    {
        if (is_string($value) && $value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$value;
        }

        return $value;
    }
}
