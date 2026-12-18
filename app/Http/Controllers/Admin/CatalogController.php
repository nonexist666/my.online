<?php

namespace App\Http\Controllers\Admin;

use App\Concerns\LogsActivity;
use App\Http\Controllers\Controller;
use App\Models\Catalog;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    use LogsActivity;

    public function index(): View
    {
        return view('admin.catalogs.index', [
            'catalogs' => Catalog::query()->withCount('templates')->ordered()->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.catalogs.create', [
            'catalog' => new Catalog(['is_active' => true, 'sort_order' => 0]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateCatalog($request);

        /** @var Catalog $catalog */
        $catalog = Catalog::create([
            'name' => $validated['name'],
            'slug' => SlugGenerator::unique($validated['name'], 'catalogs'),
            'description' => $validated['description'] ?? null,
            'sort_order' => (int) $validated['sort_order'],
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->logActivity('catalog.created', $catalog, "Membuat katalog {$catalog->name}.");

        return redirect()->route('admin.catalogs.index')->with('status', 'Katalog berhasil dibuat.');
    }

    public function edit(Catalog $catalog): View
    {
        return view('admin.catalogs.edit', [
            'catalog' => $catalog,
        ]);
    }

    public function update(Request $request, Catalog $catalog): RedirectResponse
    {
        $validated = $this->validateCatalog($request);

        $catalog->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'sort_order' => (int) $validated['sort_order'],
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->logActivity('catalog.updated', $catalog, "Memperbarui katalog {$catalog->name}.");

        return redirect()->route('admin.catalogs.index')->with('status', 'Katalog berhasil diperbarui.');
    }

    public function destroy(Catalog $catalog): RedirectResponse
    {
        if ($catalog->templates()->withTrashed()->exists()) {
            return back()->with('error', 'Katalog masih memiliki template dan tidak dapat dihapus.');
        }

        $name = $catalog->name;
        $catalog->delete();

        $this->logActivity('catalog.deleted', null, "Menghapus katalog {$name}.");

        return back()->with('status', 'Katalog berhasil dihapus.');
    }

    /**
     * @return array{name: string, description?: string|null, sort_order: int|string}
     */
    private function validateCatalog(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }
}
