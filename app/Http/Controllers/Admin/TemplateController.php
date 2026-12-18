<?php

namespace App\Http\Controllers\Admin;

use App\Concerns\LogsActivity;
use App\Http\Controllers\Controller;
use App\Models\Catalog;
use App\Models\Template;
use App\Services\ImageService;
use App\Support\SlugGenerator;
use App\Support\TemplateConfig;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TemplateController extends Controller
{
    use LogsActivity;

    public function __construct(private readonly ImageService $imageService) {}

    public function index(Request $request): View
    {
        $catalogId = $request->integer('catalog');

        $templates = Template::query()
            ->with('catalog')
            ->when($catalogId > 0, fn ($query) => $query->where('catalog_id', $catalogId))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.templates.index', [
            'templates' => $templates,
            'catalogs' => Catalog::query()->ordered()->get(),
            'catalogId' => $catalogId,
        ]);
    }

    public function create(): View
    {
        return view('admin.templates.create', [
            'template' => new Template([
                'config' => TemplateConfig::defaults(),
                'is_active' => true,
            ]),
            'catalogs' => Catalog::query()->ordered()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateTemplate($request);

        $thumbnail = $request->hasFile('thumbnail')
            ? $this->imageService->store($request->file('thumbnail'), 'templates')
            : null;

        /** @var Template $template */
        $template = Template::create([
            'catalog_id' => (int) $validated['catalog_id'],
            'name' => $validated['name'],
            'slug' => SlugGenerator::unique($validated['name'], 'templates'),
            'description' => $validated['description'] ?? null,
            'config' => TemplateConfig::normalize($validated['config']),
            'thumbnail' => $thumbnail,
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->logActivity('template.created', $template, "Membuat template {$template->name}.");

        return redirect()->route('admin.templates.index')->with('status', 'Template berhasil dibuat.');
    }

    public function edit(Template $template): View
    {
        return view('admin.templates.edit', [
            'template' => $template,
            'catalogs' => Catalog::query()->ordered()->get(),
        ]);
    }

    public function update(Request $request, Template $template): RedirectResponse
    {
        $validated = $this->validateTemplate($request);

        $thumbnail = $template->thumbnail;

        if ($request->hasFile('thumbnail')) {
            if ($template->thumbnail !== null) {
                $this->imageService->delete($template->thumbnail);
            }

            $thumbnail = $this->imageService->store($request->file('thumbnail'), 'templates');
        }

        $template->update([
            'catalog_id' => (int) $validated['catalog_id'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'config' => TemplateConfig::normalize($validated['config']),
            'thumbnail' => $thumbnail,
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->logActivity('template.updated', $template, "Memperbarui template {$template->name}.");

        return redirect()->route('admin.templates.index')->with('status', 'Template berhasil diperbarui.');
    }

    public function destroy(Template $template): RedirectResponse
    {
        $name = $template->name;
        $template->delete();

        $this->logActivity('template.deleted', $template, "Menghapus template {$name}.");

        return back()->with('status', 'Template berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateTemplate(Request $request): array
    {
        $request->merge([
            'config' => $this->mapConfigInput((array) $request->input('config', [])),
        ]);

        $configRules = collect(TemplateConfig::rules())
            ->mapWithKeys(fn (array $rules, string $key): array => ['config.'.$key => $rules])
            ->all();

        return $request->validate(array_merge([
            'catalog_id' => ['required', 'integer', 'exists:catalogs,id'],
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ], $configRules));
    }

    /**
     * Map the admin form input (visible_sections checkboxes) into the stored sections shape.
     *
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    private function mapConfigInput(array $input): array
    {
        $visible = (array) ($input['visible_sections'] ?? []);

        $sections = array_map(
            fn (string $key): array => ['key' => $key, 'visible' => in_array($key, $visible, true)],
            TemplateConfig::SECTION_KEYS,
        );

        return [
            'palette' => $input['palette'] ?? [],
            'font' => $input['font'] ?? '',
            'glass' => $input['glass'] ?? null,
            'sections' => $sections,
        ];
    }
}
