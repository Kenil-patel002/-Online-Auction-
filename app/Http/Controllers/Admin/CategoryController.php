<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;


class CategoryController extends Controller
{
   public function index(Request $request)
{
    $query = Category::query();

    // 🔎 Search by Name
    if($request->name){
        $query->where('name', 'like', '%'.$request->name.'%');
    }

    $categories = $query->paginate(5)->withQueryString();

    return view('admin.categories.index', compact('categories'));
}


    public function store(Request $request)
    {
    $request->validate([
        'name' => 'required',
        'image' => 'required|image|mimes:jpg,jpeg,png,webp'
    ]);

    $imageName = time().'.'.$request->image->extension();

    $request->image->storeAs('categories', $imageName, 'public');

    Category::create([
        'name' => $request->name,
        'image' => $imageName
    ]);

    return redirect()->route('admin.categories.index')
                     ->with('success','Category added');
}
public function create()
{
    return view('admin.categories.create');
}
public function destroy($id)
{
    $category = \App\Models\Category::findOrFail($id);

    // Delete image from storage if exists
    if ($category->image && Storage::exists('public/categories/' . $category->image)) {
        Storage::delete('public/categories/' . $category->image);
    }

    $category->delete();

    return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully!');
}

        public function edit($id)
{
    $category = Category::findOrFail($id); // Get the category
    return view('admin.categories.edit', compact('category')); // Pass it to the edit view
}



public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
    ]);

    $category = Category::findOrFail($id);
    $category->name = $request->name;

    if ($request->hasFile('image')) {

        // OLD IMAGE DELETE
        if ($category->image && Storage::disk('public')->exists('categories/'.$category->image)) {
            Storage::disk('public')->delete('categories/'.$category->image);
        }

        // NEW IMAGE SAVE
        $imageName = time().'.'.$request->image->extension();
        $request->image->storeAs('categories', $imageName, 'public');

        $category->image = $imageName;
    }

    $category->save();

    return redirect()
        ->route('admin.categories.index')
        ->with('success', 'Category updated successfully!');
}


}