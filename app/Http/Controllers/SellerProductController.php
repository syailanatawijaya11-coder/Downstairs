<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\SellerProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SellerProductController extends Controller
{
    private function checkSeller()
    {
        $seller = Auth::user();

        if (!$seller || $seller->reseller_status !== 'approved') {
            abort(403, 'Akun Seller belum disetujui Admin.');
        }

        return $seller;
    }

    public function index()
    {
        $seller = $this->checkSeller();

        $myProducts = Product::with(['category', 'sellerProducts'])
            ->where('seller_id', $seller->id)
            ->latest()
            ->get();

        return view('seller.products.index', compact(
            'seller',
            'myProducts'
        ));
    }

    public function create()
    {
        $this->checkSeller();

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('seller.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $seller = $this->checkSeller();

        $validated = $request->validate([
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')
                    ->where('is_active', true),
            ],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:1'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'images' => ['nullable', 'array', 'max:10'],
            'images.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $uploadedPaths = [];

        try {
            DB::transaction(function () use (
                $request,
                $seller,
                $validated,
                &$uploadedPaths
            ) {
                $mainImage = $request->file('image')->store(
                    'products',
                    'public'
                );

                $uploadedPaths[] = $mainImage;

                $product = Product::create([
                    'category_id' => $validated['category_id'],
                    'seller_id' => $seller->id,
                    'name' => $validated['name'],
                    'slug' => $this->generateSlug($validated['name']),
                    'description' => $validated['description'],
                    'price' => $validated['price'],
                    'stock' => $validated['stock'],
                    'image' => $mainImage,
                    'status' => 'active',
                    'is_flash_sale' => false,
                    'sale_price' => null,
                    'flash_sale_ends_at' => null,
                ]);

                foreach ($request->file('images', []) as $file) {
                    $path = $file->store('products', 'public');
                    $uploadedPaths[] = $path;

                    $product->images()->create([
                        'image' => $path,
                    ]);
                }

                SellerProduct::create([
                    'seller_id' => $seller->id,
                    'product_id' => $product->id,
                    'selling_price' => $validated['price'],
                    'discount_percent' => 0,
                    'is_active' => true,
                ]);
            });
        } catch (\Throwable $e) {
            foreach ($uploadedPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $e;
        }

        return redirect()
            ->route('seller.products.index')
            ->with(
                'success',
                'Produk berhasil ditambahkan dan langsung aktif di toko Downstairs.'
            );
    }

    public function edit($id)
    {
        $seller = $this->checkSeller();

        $sellerProduct = SellerProduct::with([
            'product.category',
            'product.images'
        ])
            ->where('seller_id', $seller->id)
            ->findOrFail($id);

        $product = $sellerProduct->product;

        if (!$product || (int) $product->seller_id !== (int) $seller->id) {
            abort(403, 'Kamu hanya dapat mengedit produk milik tokomu sendiri.');
        }

        $categories = Category::where('is_active', true)
            ->orWhere('id', $product->category_id)
            ->orderBy('name')
            ->get();

        return view('seller.products.edit', compact(
            'seller',
            'sellerProduct',
            'categories'
        ));
    }
    public function update(Request $request, $id)
    {
        $seller = $this->checkSeller();

        $sellerProduct = SellerProduct::with(['product.images'])
            ->where('seller_id', $seller->id)
            ->findOrFail($id);

        $product = $sellerProduct->product;

        if (!$product || (int) $product->seller_id !== (int) $seller->id) {
            abort(403, 'Kamu hanya dapat mengedit produk milik tokomu sendiri.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['required', 'string'],
            'selling_price' => ['required', 'numeric', 'min:1'],
            'discount_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'stock' => ['required', 'integer', 'min:0'],
            'is_active' => ['required', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'images' => ['nullable', 'array', 'max:10'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'delete_images' => ['nullable', 'array'],
            'delete_images.*' => ['integer'],
            'delete_main_image' => ['nullable', 'boolean'],
        ]);

        $discount = $validated['discount_percent'] ?? 0;
        $finalPrice = $validated['selling_price']
            - ($validated['selling_price'] * $discount / 100);

        if ($finalPrice <= 0) {
            return back()->withErrors([
                'discount_percent' => 'Harga setelah diskon harus lebih dari Rp0.',
            ])->withInput();
        }

        $uploadedPaths = [];
        $filesToDelete = [];
        $newMainImage = null;

        try {
            if ($request->hasFile('image')) {
                $newMainImage = $request->file('image')->store('products', 'public');
                $uploadedPaths[] = $newMainImage;
            }

            $newAdditionalImages = [];

            foreach ($request->file('images', []) as $file) {
                $imagePath = $file->store('products', 'public');
                $uploadedPaths[] = $imagePath;
                $newAdditionalImages[] = $imagePath;
            }

            DB::transaction(function () use (
                $sellerProduct,
                $product,
                $validated,
                $discount,
                $newMainImage,
                $newAdditionalImages,
                $request,
                &$filesToDelete
            ) {
                $oldMainImage = $product->image;

                $deleteMain = $request->boolean('delete_main_image');

                $product->update([
                    'name' => $validated['name'],
                    'category_id' => $validated['category_id'],
                    'description' => $validated['description'],
                    'price' => $validated['selling_price'],
                    'stock' => $validated['stock'],
                    'image' => $newMainImage
                        ?? ($deleteMain ? null : $oldMainImage),
                    'status' => 'active',
                ]);

                if ($newMainImage && $oldMainImage) {
                    $filesToDelete[] = $oldMainImage;
                } elseif ($deleteMain && $oldMainImage) {
                    $filesToDelete[] = $oldMainImage;
                }

                $sellerProduct->update([
                    'selling_price' => $validated['selling_price'],
                    'discount_percent' => $discount,
                    'is_active' => $validated['is_active'],
                ]);

                $deleteIds = $validated['delete_images'] ?? [];

                if (!empty($deleteIds)) {
                    $photos = $product->images()
                        ->whereIn('id', $deleteIds)
                        ->get();

                    if ($photos->count() !== count(array_unique($deleteIds))) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'delete_images' => 'Ada foto yang tidak termasuk produk ini.',
                        ]);
                    }

                    foreach ($photos as $photo) {
                        $filesToDelete[] = $photo->image;
                        $photo->delete();
                    }
                }

                foreach ($newAdditionalImages as $imagePath) {
                    $product->images()->create([
                        'image' => $imagePath,
                    ]);
                }
            });

        } catch (\Throwable $e) {
            foreach ($uploadedPaths as $uploadedPath) {
                Storage::disk('public')->delete($uploadedPath);
            }

            throw $e;
        }

        foreach (array_unique($filesToDelete) as $oldPath) {
            if ($oldPath && !in_array($oldPath, $uploadedPaths, true)) {
                Storage::disk('public')->delete($oldPath);
            }
        }

        return redirect()
            ->route('seller.products.index')
            ->with('success', 'Informasi dan foto produk berhasil diperbarui.');
    }
    public function destroy($id)
    {
        $seller = $this->checkSeller();

        $sellerProduct = SellerProduct::with('product')
            ->where('seller_id', $seller->id)
            ->findOrFail($id);

        $product = $sellerProduct->product;

        DB::transaction(function () use ($sellerProduct, $product) {
            $sellerProduct->delete();

            if (
                $product &&
                $product->seller_id !== null &&
                $product->orderItems()->doesntExist()
            ) {
                $product->delete();
            }
        });

        return redirect()
            ->route('seller.products.index')
            ->with('success', 'Produk berhasil dihapus dari toko.');
    }

    private function generateSlug(string $name): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (Product::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
