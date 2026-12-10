<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class CategoryController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $categories = Category::where('user_id', Auth::id())
            ->withCount('tasks')
            ->get();
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:255',
            'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ]);

        $data['user_id'] = Auth::id();
        Category::create($data);

        return redirect()->route('categories.index')->with('success', __('messages.category_created'));
    }

    public function edit(Category $category)
    {
        $this->authorize('update', $category);
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $this->authorize('update', $category);

        $data = $request->validate([
            'name' => 'required|max:255',
            'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ]);

        $category->update($data);

        return redirect()->route('categories.index')->with('success', __('messages.category_updated'));
    }

    public function destroy(Category $category)
    {
        $this->authorize('delete', $category);
        $category->delete();
        return redirect()->route('categories.index')->with('success', __('messages.category_deleted'));
    }
}
