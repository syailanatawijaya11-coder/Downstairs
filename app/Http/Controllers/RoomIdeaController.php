<?php

namespace App\Http\Controllers;

use App\Models\RoomIdea;
use Illuminate\Http\Request;

class RoomIdeaController extends Controller
{
    public function index(Request $request)
    {
        $categories = RoomIdea::where('is_active', true)
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $ideas = RoomIdea::where('is_active', true)
            ->with(['products' => function ($query) {
                $query->where('products.status', 'active')
                    ->with('category');
            }])
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category', $request->category);
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('ideas.index', compact('ideas', 'categories'));
    }

    public function show($slug)
    {
        $idea = RoomIdea::where('slug', $slug)
            ->where('is_active', true)
            ->with(['products' => function ($query) {
                $query->where('products.status', 'active')
                    ->with('category');
            }])
            ->firstOrFail();

        return view('ideas.show', compact('idea'));
    }
}