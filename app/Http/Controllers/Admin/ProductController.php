<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
            'stock' => ['nullable', 'in:low,out'],
        ]);

        $products = Product::with('category')
            ->search($filters['q'] ?? null)
            ->inCategory($filters['category'] ?? null)
            ->when(($filters['stock'] ?? null) === 'low', fn ($q) => $q->lowStock())
            ->when(($filters['stock'] ?? null) === 'out', fn ($q) => $q->where('stock', 0))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'categories' => Category::orderBy('sort_order')->get(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, requireImage: true);
        $data['image'] = $this->storeImage($request);

        $product = Product::create($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', "Prodotto «{$product->name}» creato.");
    }

    public function edit(Product $product): View
    {
        return view('admin.products.edit', [
            'product' => $product,
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validated($request, $product);

        if ($image = $this->storeImage($request)) {
            $data['image'] = $image;
        }

        $product->update($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', "Prodotto «{$product->name}» aggiornato.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        $name = $product->name;
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', "Prodotto «{$name}» eliminato.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Product $product = null, bool $requireImage = false): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:170'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'brand' => ['required', 'string', 'max:80'],
            'short_description' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:5000'],
            'features' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0', 'max:999999'],
            'compare_price' => ['nullable', 'numeric', 'min:0', 'max:999999'],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'low_stock_threshold' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'is_featured' => ['nullable', 'boolean'],
            'is_deal' => ['nullable', 'boolean'],
            'image' => [$requireImage ? 'required' : 'nullable', 'image', 'max:4096'],
        ]);

        $data['features'] = collect(explode("\n", (string) ($data['features'] ?? '')))
            ->map(fn ($feature) => trim($feature))
            ->filter()
            ->values()
            ->all();

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_deal'] = $request->boolean('is_deal');

        if (blank($data['compare_price'] ?? null)) {
            $data['compare_price'] = null;
        }

        if (blank($data['low_stock_threshold'] ?? null)) {
            $data['low_stock_threshold'] = null;
        }

        $slug = Str::slug((string) (($data['slug'] ?? null) ?: $data['name'])) ?: Str::random(8);
        $base = $slug;
        $index = 2;

        while (Product::where('slug', $slug)->when($product, fn ($q) => $q->whereKeyNot($product->id))->exists()) {
            $slug = $base.'-'.$index++;
        }

        $data['slug'] = $slug;

        return $data;
    }

    private function storeImage(Request $request): ?string
    {
        $file = $request->file('image');

        if (! $file) {
            return null;
        }

        $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
            .'-'.Str::lower(Str::random(6))
            .'.'.$file->getClientOriginalExtension();

        $file->move(public_path('images/products'), $filename);

        return $filename;
    }
}
