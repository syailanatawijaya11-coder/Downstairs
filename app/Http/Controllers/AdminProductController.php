<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminProductController extends Controller
{
    // MENAMPILKAN SEMUA PRODUK
    public function index(Request $request)
    {
        $query = Product::with(['category', 'seller']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $products = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.products.index', compact('products'));
    }

    // FORM TAMBAH PRODUK
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.products.create', compact('categories'));
    }

    // SIMPAN PRODUK BARU
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],

            'images' => ['nullable', 'array', 'max:10'],
            'images.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'status' => [
                'required',
                Rule::in(['pending', 'active', 'rejected']),
            ],

            'is_flash_sale' => ['nullable', 'boolean'],

            'sale_price' => [
                'nullable',
                'required_if:is_flash_sale,1',
                'numeric',
                'min:0',
                'lt:price',
            ],

            'flash_sale_ends_at' => [
                'nullable',
                'required_if:is_flash_sale,1',
                'date',
                'after:now',
            ],
        ], [
            'images.max' => 'Maksimal 10 foto untuk satu produk.',
            'images.*.image' => 'File yang diunggah harus berupa gambar.',
            'images.*.max' => 'Ukuran setiap foto maksimal 5 MB.',
            'sale_price.required_if' => 'Harga Flash Sale wajib diisi jika Flash Sale diaktifkan.',
            'sale_price.lt' => 'Harga Flash Sale harus lebih rendah dari harga normal.',
            'flash_sale_ends_at.required_if' => 'Tanggal berakhir Flash Sale wajib diisi.',
            'flash_sale_ends_at.after' => 'Tanggal berakhir Flash Sale harus setelah waktu sekarang.',
        ]);

        $validated['slug'] = $this->generateSlug($validated['name']);
        $validated['seller_id'] = null;
        $validated['is_flash_sale'] = $request->boolean('is_flash_sale');

        if (!$validated['is_flash_sale']) {
            $validated['sale_price'] = null;
            $validated['flash_sale_ends_at'] = null;
        }

        unset($validated['images']);

        $uploadedPaths = [];

        try {
            DB::transaction(function () use (
                $request,
                &$validated,
                &$uploadedPaths
            ) {
                // Upload seluruh foto.
                if ($request->hasFile('images')) {
                    foreach ($request->file('images') as $file) {
                        $path = $file->store('products', 'public');
                        $uploadedPaths[] = $path;
                    }
                }

                // Foto pertama menjadi foto utama.
                $validated['image'] = $uploadedPaths[0] ?? null;

                $product = Product::create($validated);

                // Foto berikutnya menjadi foto galeri.
                foreach (array_slice($uploadedPaths, 1) as $path) {
                    $product->images()->create([
                        'image' => $path,
                    ]);
                }
            });
        } catch (\Throwable $e) {
            foreach ($uploadedPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $e;
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    // FORM EDIT PRODUK
    public function edit($id)
    {
        $product = Product::with('images')->findOrFail($id);
        $categories = Category::orderBy('name')->get();

        return view('admin.products.edit', compact(
            'product',
            'categories'
        ));
    }

    // UPDATE PRODUK
    public function update(Request $request, $id)
    {
        $product = Product::with('images')->findOrFail($id);

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],

            // FOTO UTAMA BARU
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            // FOTO GALERI BARU
            'images' => ['nullable', 'array', 'max:10'],
            'images.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            // FOTO GALERI YANG AKAN DIHAPUS
            'remove_image_ids' => ['nullable', 'array'],
            'remove_image_ids.*' => [
                'integer',
                Rule::exists('product_images', 'id')
                    ->where('product_id', $product->id),
            ],

            'status' => [
                'required',
                Rule::in(['pending', 'active', 'rejected']),
            ],

            'is_flash_sale' => ['nullable', 'boolean'],

            'sale_price' => [
                'nullable',
                'required_if:is_flash_sale,1',
                'numeric',
                'min:0',
                'lt:price',
            ],

            'flash_sale_ends_at' => [
                'nullable',
                'required_if:is_flash_sale,1',
                'date',
                'after:now',
            ],
        ], [
            'images.max' => 'Maksimal 10 foto tambahan dalam satu kali unggah.',
            'images.*.image' => 'File yang diunggah harus berupa gambar.',
            'images.*.max' => 'Ukuran setiap foto maksimal 5 MB.',
            'sale_price.required_if' => 'Harga Flash Sale wajib diisi jika Flash Sale diaktifkan.',
            'sale_price.lt' => 'Harga Flash Sale harus lebih rendah dari harga normal.',
            'flash_sale_ends_at.required_if' => 'Tanggal berakhir Flash Sale wajib diisi.',
            'flash_sale_ends_at.after' => 'Tanggal berakhir Flash Sale harus setelah waktu sekarang.',
        ]);

        // PERBARUI SLUG JIKA NAMA BERUBAH
        if ($product->name !== $validated['name']) {
            $validated['slug'] = $this->generateSlug(
                $validated['name'],
                $product->id
            );
        }

        $validated['is_flash_sale'] = $request->boolean('is_flash_sale');

        if (!$validated['is_flash_sale']) {
            $validated['sale_price'] = null;
            $validated['flash_sale_ends_at'] = null;
        }

        unset(
            $validated['images'],
            $validated['remove_image_ids']
        );

        $newPaths = [];
        $oldPaths = [];

        try {
            DB::transaction(function () use (
                $request,
                $product,
                &$validated,
                &$newPaths,
                &$oldPaths
            ) {
                // GANTI FOTO UTAMA
                if ($request->hasFile('image')) {
                    $newMainImage = $request->file('image')
                        ->store('products', 'public');

                    $newPaths[] = $newMainImage;

                    if ($product->image) {
                        $oldPaths[] = $product->image;
                    }

                    $validated['image'] = $newMainImage;
                }

                $product->update($validated);

                // HAPUS FOTO GALERI YANG DIPILIH
                $removeIds = $request->input(
                    'remove_image_ids',
                    []
                );

                if (!empty($removeIds)) {
                    $imagesToDelete = $product->images()
                        ->whereIn('id', $removeIds)
                        ->get();

                    foreach ($imagesToDelete as $galleryImage) {
                        $oldPaths[] = $galleryImage->image;
                        $galleryImage->delete();
                    }
                }

                // TAMBAHKAN FOTO GALERI BARU
                if ($request->hasFile('images')) {
                    foreach ($request->file('images') as $file) {
                        $path = $file->store('products', 'public');
                        $newPaths[] = $path;

                        $product->images()->create([
                            'image' => $path,
                        ]);
                    }
                }
            });
        } catch (\Throwable $e) {
            foreach ($newPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $e;
        }

        // Hapus file lama setelah perubahan database berhasil.
        foreach ($oldPaths as $path) {
            Storage::disk('public')->delete($path);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    // HAPUS PRODUK
    public function destroy($id)
    {
        $product = Product::with('images')->findOrFail($id);

        $imagePaths = [];

        if ($product->image) {
            $imagePaths[] = $product->image;
        }

        foreach ($product->images as $galleryImage) {
            $imagePaths[] = $galleryImage->image;
        }

        DB::transaction(function () use ($product) {
            $product->delete();
        });

        // Hapus semua file foto setelah produk berhasil dihapus.
        foreach ($imagePaths as $path) {
            Storage::disk('public')->delete($path);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    // MEMBUAT SLUG UNIK
    private function generateSlug($name, $ignoreId = null)
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $number = 1;

        while (
            Product::where('slug', $slug)
                ->when(
                    $ignoreId,
                    fn ($query) => $query->where('id', '!=', $ignoreId)
                )
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $number;
            $number++;
        }

        return $slug;
    }
}
