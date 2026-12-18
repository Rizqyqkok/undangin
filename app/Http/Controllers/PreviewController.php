<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\Template;
use App\Support\InvitationRenderer;
use App\Support\TemplateRegistry;
use Illuminate\Support\Facades\Gate;

class PreviewController extends Controller
{
    public function __construct(private readonly InvitationRenderer $renderer) {}

    /** GET /preview/{invitation} — signed URL + owner-only. Renders the SAME template as the public page. */
    public function invitation(Invitation $invitation)
    {
        Gate::authorize('view', $invitation);

        return $this->renderer->response($invitation, 'preview');
    }

    /** GET /templates/{template}/preview — dummy data for the catalog. */
    public function template(Template $template)
    {
        abort_unless($template->is_active, 404);

        return $this->renderer->response($this->renderer->sample($template), 'sample');
    }

    public function thumbnail(Template $template)
    {
        $file = TemplateRegistry::thumbnailFile($template->component);
        abort_unless($file, 404);

        return response()->file($file, [
            'Cache-Control' => 'public, max-age=86400, s-maxage=604800',
            'Content-Type' => str_ends_with($file, '.svg') ? 'image/svg+xml' : mime_content_type($file),
        ]);
    }
}
