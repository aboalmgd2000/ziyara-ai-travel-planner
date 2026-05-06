<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category; // 👈 السطر ده كان ناقص (استدعاء الموديل)
use Illuminate\Support\Str; // 👈 السطر ده كان ناقص (عشان دالة الـ slug تشتغل)

class CategoryController extends Controller
{
    public function index() {
        // بنجيب الكاتيجوريز مع عدد الأماكن المرتبطة بكل واحدة
        $categories = Category::withCount('destinations')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function create() {
        return view('admin.categories.create');
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required|unique:categories|max:255',
            'icon' => 'nullable'
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'icon' => $request->icon,
        ]);

        // 👈 لازم نكتب admin. قبل اسم الروت
        return redirect()->route('admin.categories.index')->with('success', 'Category Created Successfully!');
    }

    public function edit(Category $category) {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category) {
        $request->validate([
            'name' => 'required|max:255|unique:categories,name,' . $category->id,
            'icon' => 'nullable'
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'icon' => $request->icon,
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Category Updated!');
    }

    public function destroy(Category $category) {
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Category Deleted!');
    }
}