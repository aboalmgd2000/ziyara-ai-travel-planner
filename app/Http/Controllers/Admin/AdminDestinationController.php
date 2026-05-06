<?php

namespace App\Http\Controllers\Admin;

use App\Models\Destination;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminDestinationController extends Controller
{
    // 1. عرض جدول كل الوجهات
    public function index()
    {
        $destinations = Destination::latest()->get();
        return view('admin.destinations.index', compact('destinations'));
    }

    // 2. عرض صفحة "إضافة وجهة جديدة"
    public function create()
    {
        return view('admin.destinations.create');
    }

    // 3. استلام البيانات وحفظها (المعدلة للـ 3D والسعر)
    public function store(Request $request)
    {
        // 🆕 شيلنا 'image_360' من الاستثناءات عشان الكنترولر ياخد اللينك ويسجله كنص
        $data = $request->except(['image', 'gallery']);

        // السطر السحري: توليد الـ slug أوتوماتيك من الاسم
        $data['slug'] = Str::slug($request->name);

        // 1. حفظ الصورة الرئيسية
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('destinations', 'public');
        }

        // ❌ مسحنا كود الـ image_360 القديم لأن اللينك بيدخل الداتابيز أوتوماتيك دلوقتي ❌

        // 2. حفظ صور الألبوم (Gallery)
        $galleryPaths = [];
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $file) {
                $galleryPaths[] = $file->store('destinations/gallery', 'public');
            }
        }
        $data['gallery'] = $galleryPaths; // هتروح للداتابيز كـ Array والموديل هيحولها JSON

        // تظبيط الـ Checkboxes
        $data['is_featured'] = $request->has('is_featured') ? 1 : 0;
        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        
        Destination::create($data);

        return redirect()->route('admin.destinations.index')->with('success', 'Destination created successfully!');
    }

    // 4. عرض صفحة التعديل (المعدلة)
    public function edit($id)
    {
        $destination = Destination::findOrFail($id);
        return view('admin.destinations.edit', compact('destination'));
    }

    public function update(Request $request, $id)
    {
        $destination = Destination::findOrFail($id);
        
        // 🆕 شيلنا 'image_360' من هنا كمان
        $data = $request->except(['image', 'gallery']);

        // تحديث الـ slug لو عدلنا الاسم
        if ($request->has('name')) {
            $data['slug'] = Str::slug($request->name);
        }

        // 1. تحديث الصورة الرئيسية
        if ($request->hasFile('image')) {
            if ($destination->image) {
                Storage::disk('public')->delete($destination->image);
            }
            $data['image'] = $request->file('image')->store('destinations', 'public');
        }

        // ❌ مسحنا كود تعديل ومسح الـ image_360 القديم ❌

        // 2. تحديث صور الألبوم (Gallery)
        if ($request->hasFile('gallery')) {
            // مسح الصور القديمة من السيرفر
            if (!empty($destination->gallery) && is_array($destination->gallery)) {
                foreach ($destination->gallery as $oldImage) {
                    Storage::disk('public')->delete($oldImage);
                }
            }

            // رفع الصور الجديدة
            $galleryPaths = [];
            foreach ($request->file('gallery') as $file) {
                $galleryPaths[] = $file->store('destinations/gallery', 'public');
            }
            $data['gallery'] = $galleryPaths;
        }

        // تظبيط الـ Checkboxes
        $data['is_featured'] = $request->has('is_featured') ? 1 : 0;
        $data['is_active'] = $request->has('is_active') ? 1 : 0;

        $destination->update($data);

        return redirect()->route('admin.destinations.index')->with('success', 'Destination updated successfully!');
    }

    // --- باقي الدوال (Trash, Restore, Delete) كما هي بدون تغيير ---
    public function trash() {
        $destinations = Destination::onlyTrashed()->get();
        return view('admin.destinations.trash', compact('destinations'));
    }

    public function restore($id) {
        $destination = Destination::withTrashed()->findOrFail($id);
        $destination->restore();
        return redirect()->route('admin.destinations.index')->with('success', 'تم استرجاع الوجهة بنجاح!');
    }

    public function forceDelete($id) {
        $destination = Destination::withTrashed()->findOrFail($id);
        $destination->forceDelete();
        return redirect()->back()->with('success', 'تم الحذف النهائي بنجاح!');
    }

    public function destroy($id) {
        $item = Destination::findOrFail($id);
        $item->delete();
        return redirect()->back()->with('success', 'تم النقل لسلة المهملات');
    }

    public function show($id) {
        $destination = Destination::findOrFail($id);
        return view('admin.destinations.show', compact('destination'));
    }
}