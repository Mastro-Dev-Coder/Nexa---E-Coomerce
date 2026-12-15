<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public const ICONS = ['headphones', 'laptop', 'home', 'shirt', 'dumbbell', 'sparkles', 'package'];

    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => Category::withCount('products')->orderBy('sort_order')->get(),
            'icons' => self::ICONS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        Category::create($data);

        return redirect()->route('admin.categories.index')->with('success', "Categoria «{$data['name']}» creata.");
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $this->validated($request, $category);
        $category->update($data);

        return redirect()->route('admin.categories.index')->with('success', "Categoria «{$category->name}» aggiornata.");
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return redirect()
                ->route('admin.categories.index')
                ->with('error', 'Non puoi eliminare una categoria con prodotti. Sposta prima i prodotti.');
        }

        $name = $category->name;
        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', "Categoria «{$name}» eliminata.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Category $category = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'slug' => ['nullable', 'string', 'max:90'],
            'icon' => ['required', 'in:'.implode(',', self::ICONS)],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ]);

        $slug = Str::slug((string) (($data['slug'] ?? null) ?: $data['name'])) ?: Str::random(6);
        $base = $slug;
        $index = 2;

        while (Category::where('slug', $slug)->when($category, fn ($q) => $q->whereKeyNot($category->id))->exists()) {
            $slug = $base.'-'.$index++;
        }

        $data['slug'] = $slug;

        return $data;
    }
}
