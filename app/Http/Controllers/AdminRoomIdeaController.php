<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\RoomIdea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminRoomIdeaController extends Controller
{
    private function products()
    {
        return Product::where('status', 'active')
            ->orderBy('name')
            ->get();
    }

    public function index()
    {
        $ideas = RoomIdea::withCount('products')
            ->latest()
            ->paginate(10);

        return view('admin.ideas.index', compact('ideas'));
    }

    public function create()
    {
        return view('admin.ideas.form', [
            'idea' => new RoomIdea(),
            'products' => $this->products(),
            'editing' => false,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateIdea($request);

        $productIds = $validated['product_ids'] ?? [];
        unset($validated['product_ids']);

        $validated['slug'] = $this->makeSlug($validated['title']);

        $validated['image'] = $request->file('image')
            ->store('room-ideas', 'public');

        $idea = RoomIdea::create($validated);

        $idea->products()->sync($productIds);

        return redirect()->route('admin.ideas.index')
            ->with('success', 'Inspirasi desain berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $idea = RoomIdea::with('products')->findOrFail($id);

        return view('admin.ideas.form', [
            'idea' => $idea,
            'products' => $this->products(),
            'editing' => true,
        ]);
    }

    public function update(Request $request, $id)
    {
        $idea = RoomIdea::findOrFail($id);

        $validated = $this->validateIdea($request, $idea);

        $productIds = $validated['product_ids'] ?? [];
        unset($validated['product_ids']);

        if ($idea->title !== $validated['title']) {
            $validated['slug'] = $this->makeSlug(
                $validated['title'],
                $idea->id
            );
        }

        if ($request->hasFile('image')) {
            $newImage = $request->file('image')
                ->store('room-ideas', 'public');

            Storage::disk('public')->delete($idea->image);

            $validated['image'] = $newImage;
        }

        $idea->update($validated);

        $idea->products()->sync($productIds);

        return redirect()->route('admin.ideas.index')
            ->with('success', 'Inspirasi desain berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $idea = RoomIdea::findOrFail($id);

        Storage::disk('public')->delete($idea->image);

        $idea->delete();

        return redirect()->route('admin.ideas.index')
            ->with('success', 'Inspirasi desain berhasil dihapus.');
    }

    private function validateIdea(Request $request, $idea = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'image' => [
                $idea ? 'nullable' : 'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'is_active' => ['required', 'boolean'],
            'product_ids' => ['nullable', 'array'],
            'product_ids.*' => [
                'integer',
                'distinct',
                Rule::exists('products', 'id')->where('status', 'active'),
            ],
        ]);
    }

    private function makeSlug($title, $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $number = 1;

        while (
            RoomIdea::where('slug', $slug)
                ->when(
                    $ignoreId,
                    fn ($query) => $query->where('id', '!=', $ignoreId)
                )
                ->exists()
        ) {
            $slug = $base . '-' . $number++;
        }

        return $slug;
    }
}