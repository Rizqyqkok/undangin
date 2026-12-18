<?php

namespace Tests\Feature;

use App\Models\Template;
use App\Support\SchemaValidator;
use App\Support\TemplateRegistry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TemplateCatalogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        app(TemplateRegistry::class)->sync();
    }

    public function test_all_templates_sync_render_preview_thumbnail_and_pass_strict_schema(): void
    {
        $newRegular = [
            'sage-botanical',
            'senja-terracotta',
            'andalusia',
            'taman-malam',
            'pesisir-bali',
            'songket-minang',
            'padma-bali',
            'vogue-editorial',
            'lavender-mist',
            'art-deco-gatsby',
        ];
        $newPremium = [
            'maharaja-emas',
            'istana-marmer',
        ];

        $templates = Template::orderBy('sort')->get();
        $this->assertGreaterThanOrEqual(15, $templates->count());

        foreach ($newPremium as $key) {
            $tpl = $templates->firstWhere('component', $key);
            $this->assertNotNull($tpl, "Missing premium template: {$key}");
            $this->assertTrue($tpl->is_premium, "Template {$key} must be premium");
        }

        foreach ($newRegular as $key) {
            $tpl = $templates->firstWhere('component', $key);
            $this->assertNotNull($tpl, "Missing template: {$key}");
            $this->assertFalse($tpl->is_premium, "Template {$key} must be regular (non-premium)");
        }

        $validator = app(SchemaValidator::class);

        foreach ($templates as $template) {
            // Strict schema validation on sample_data
            $validated = $validator->validate($template, $template->sample_data, strict: true);
            $this->assertNotEmpty($validated, "Empty validated sample_data for {$template->component}");

            // Preview endpoint renders cleanly with scoped template class & Google Fonts
            $this->get(route('templates.preview', $template))
                ->assertOk()
                ->assertSee('class="t-'.$template->component.'"', false)
                ->assertSee('fonts.googleapis.com', false)
                ->assertDontSee('Bapak Bapak')
                ->assertDontSee('Ibu Ibu');

            // Thumbnail endpoint serves valid SVG
            $thumb = $this->get(route('templates.thumbnail', $template));
            $thumb->assertOk();
            $this->assertStringContainsString('svg', (string) $thumb->headers->get('content-type'));
        }

        // Catalog page renders all synced templates
        $catalog = $this->get(route('templates.index'))->assertOk();
        foreach ($templates as $template) {
            $catalog->assertSee($template->name);
        }
    }
}
