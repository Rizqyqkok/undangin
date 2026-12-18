<?php

namespace App\Livewire;

use App\Models\Invitation;
use App\Models\Template;
use App\Support\InvitationFactory;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Katalog Template')]
class TemplateCatalog extends Component
{
    #[Url(as: 'kategori')]
    public string $category = '';

    #[Url(as: 'pratinjau')]
    public ?string $preview = null;

    public bool $mobile = true;

    public function showPreview(string $component): void
    {
        $this->preview = $component;
        $this->mobile = true;
    }

    public function closePreview(): void
    {
        $this->preview = null;
    }

    public function useTemplate(string $component, InvitationFactory $factory)
    {
        $template = Template::where('component', $component)->where('is_active', true)->firstOrFail();

        if (! Auth::check()) {
            session()->put('url.intended', route('templates.index', ['pratinjau' => $component]));

            return $this->redirectRoute('register');
        }

        $this->authorize('create', Invitation::class);
        $invitation = $factory->create(Auth::user(), $template);

        return $this->redirectRoute('invitations.edit', $invitation);
    }

    public function render()
    {
        $templates = Template::query()
            ->where('is_active', true)
            ->when($this->category !== '', fn ($q) => $q->where('category', $this->category))
            ->orderBy('sort')->orderBy('name')
            ->get();

        return view('livewire.template-catalog', [
            'templates' => $templates,
            'categories' => Template::categories(),
            'previewTemplate' => $this->preview ? Template::where('component', $this->preview)->where('is_active', true)->first() : null,
        ]);
    }
}
