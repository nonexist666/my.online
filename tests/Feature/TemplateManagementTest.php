<?php

use App\Models\Catalog;
use App\Models\Invitation;
use App\Models\Template;
use App\Models\User;
use App\Services\ImageService;
use App\Support\TemplateConfig;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function templateFormPayload(Catalog $catalog, array $overrides = []): array
{
    return array_replace_recursive([
        'catalog_id' => $catalog->id,
        'name' => 'Template Uji',
        'description' => 'Deskripsi template uji',
        'is_active' => '1',
        'config' => [
            'palette' => TemplateConfig::DEFAULT_PALETTE,
            'font' => 'helvetica',
            'glass' => '0.6',
            'visible_sections' => ['couple', 'events', 'wishes'],
        ],
    ], $overrides);
}

it('lets an admin create, update, and delete an empty catalog', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('admin.catalogs.store'), [
            'name' => 'Aqua Glass',
            'description' => 'Kategori kaca bening',
            'sort_order' => 1,
            'is_active' => '1',
        ])
        ->assertRedirect(route('admin.catalogs.index'));

    $catalog = Catalog::query()->where('slug', 'aqua-glass')->firstOrFail();

    $this->actingAs($admin)
        ->put(route('admin.catalogs.update', $catalog), [
            'name' => 'Aqua Glass 2',
            'sort_order' => 2,
        ])
        ->assertRedirect(route('admin.catalogs.index'));

    expect($catalog->fresh()->name)->toBe('Aqua Glass 2')
        ->and($catalog->fresh()->is_active)->toBeFalse();

    $this->actingAs($admin)
        ->delete(route('admin.catalogs.destroy', $catalog));

    expect(Catalog::query()->find($catalog->id))->toBeNull();
});

it('refuses to delete a catalog that still has templates', function () {
    $admin = User::factory()->admin()->create();
    $template = Template::factory()->create();

    $this->actingAs($admin)
        ->delete(route('admin.catalogs.destroy', $template->catalog))
        ->assertSessionHas('error');

    expect(Catalog::query()->find($template->catalog_id))->not->toBeNull();
});

it('creates a template with validated config and webp variants', function () {
    Storage::fake('public');
    $admin = User::factory()->admin()->create();
    $catalog = Catalog::factory()->create();

    $this->actingAs($admin)
        ->post(route('admin.templates.store'), templateFormPayload($catalog, [
            'thumbnail' => UploadedFile::fake()->image('thumb.jpg', 1200, 800),
        ]))
        ->assertRedirect(route('admin.templates.index'));

    $template = Template::query()->where('name', 'Template Uji')->firstOrFail();

    expect($template->slug)->toBe('template-uji')
        ->and($template->config['font'])->toBe('helvetica')
        ->and($template->config['glass'])->toBe(0.6)
        ->and($template->config['palette'])->toBe(TemplateConfig::DEFAULT_PALETTE)
        ->and($template->thumbnail)->not->toBeNull();

    $base = $template->thumbnail;

    foreach ([400, 800, 1600] as $width) {
        Storage::disk('public')->assertExists("{$base}-{$width}.webp");
    }

    Storage::disk('public')->assertExists("{$base}-blur.webp");

    $visible = collect($template->config['sections'])->where('visible', true)->pluck('key')->all();

    expect($visible)->toBe(['couple', 'events', 'wishes']);
});

it('rejects an invalid palette color and an unknown font', function () {
    $admin = User::factory()->admin()->create();
    $catalog = Catalog::factory()->create();

    $this->actingAs($admin)
        ->post(route('admin.templates.store'), templateFormPayload($catalog, [
            'config' => ['palette' => ['sky' => 'biru']],
        ]))
        ->assertSessionHasErrors('config.palette.sky');

    $this->actingAs($admin)
        ->post(route('admin.templates.store'), templateFormPayload($catalog, [
            'config' => ['font' => 'comic-sans'],
        ]))
        ->assertSessionHasErrors('config.font');
});

it('rejects a thumbnail that is not an image or exceeds 2 MB', function () {
    Storage::fake('public');
    $admin = User::factory()->admin()->create();
    $catalog = Catalog::factory()->create();

    $this->actingAs($admin)
        ->post(route('admin.templates.store'), templateFormPayload($catalog, [
            'thumbnail' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ]))
        ->assertSessionHasErrors('thumbnail');

    $this->actingAs($admin)
        ->post(route('admin.templates.store'), templateFormPayload($catalog, [
            'thumbnail' => UploadedFile::fake()->image('besar.jpg', 1200, 800)->size(3000),
        ]))
        ->assertSessionHasErrors('thumbnail');
});

it('replaces the old thumbnail files when updating a template', function () {
    Storage::fake('public');
    $admin = User::factory()->admin()->create();
    $images = app(ImageService::class);

    $oldBase = $images->store(UploadedFile::fake()->image('lama.jpg', 800, 600), 'templates');
    $template = Template::factory()->create(['thumbnail' => $oldBase]);

    $this->actingAs($admin)
        ->put(route('admin.templates.update', $template), templateFormPayload($template->catalog, [
            'name' => $template->name,
            'thumbnail' => UploadedFile::fake()->image('baru.jpg', 900, 700),
        ]))
        ->assertSessionHasNoErrors();

    $template->refresh();

    expect($template->thumbnail)->not->toBe($oldBase);

    Storage::disk('public')->assertMissing("{$oldBase}-400.webp");
    Storage::disk('public')->assertExists("{$template->thumbnail}-400.webp");
});

it('soft deletes a template without breaking existing invitations', function () {
    $admin = User::factory()->admin()->create();
    $invitation = Invitation::factory()->create();
    $template = $invitation->template;

    $this->actingAs($admin)->delete(route('admin.templates.destroy', $template));

    expect(Template::query()->find($template->id))->toBeNull()
        ->and(Template::withTrashed()->find($template->id))->not->toBeNull()
        ->and($invitation->fresh()->template?->id)->toBe($template->id);
});

it('forbids customers from managing catalogs and templates', function () {
    $customer = User::factory()->create();
    $template = Template::factory()->create();

    $this->actingAs($customer)->get(route('admin.catalogs.index'))->assertForbidden();
    $this->actingAs($customer)->get(route('admin.templates.index'))->assertForbidden();
    $this->actingAs($customer)->post(route('admin.templates.store'), [])->assertForbidden();
    $this->actingAs($customer)->delete(route('admin.templates.destroy', $template))->assertForbidden();
});
