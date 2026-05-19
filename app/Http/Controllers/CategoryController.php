<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    //Müşterilər üçün kateqoriyaların siyahısı
    public function index()
    {
        $categories = Category::latest()->get();
        return view('categories.index', compact('categories'));
    }

    // Kateqoriyaların idarəetmə və siyahı səhifəsi
    public function adminIndex()
    {
        // Həm kateqoriyaları, həm də onlara aid məhsulların sayını gətirir
        $categories = Category::withCount('products')->latest()->get();
        return view('admin.categories.index', compact('categories'));
    }

    //Yeni kateqoriya yaratma forması
    public function create()
    {
        return view('admin.categories.create');
    }
     // Həm yeni kateqoriyanı, həm də onun içindəki ilk məhsulu eyni anda qeyd edir
    public function store(Request $request)
    {
        // Həm kateqoriya, həm də məhsul sahələrinin validasiyası
        $request->validate([
            'category_name' => 'required|string|max:255|unique:categories,name',
            'product_name'  => 'required|string|max:255',
            'price'         => 'required|numeric|min:0',
            'desc'          => 'nullable|string',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status'        => 'required|in:active,inactive'
        ]);

        // Öncə Kateqoriyanı yaradırıq
        $category = Category::create([
            'name' => $request->category_name,
            'slug' => Str::slug($request->category_name)
        ]);

        //Məhsulun şəklini yükləyirik (əgər seçilibsə)
        $imagePath = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $imagePath = '/storage/' . $path;
        }

        // Yaradılan kateqoriyanın ID-sini bağlayaraq ilk məhsulu əlavə edirik
        Product::create([
            'category_id' => $category->id,
            'name'        => $request->product_name,
            'price'       => $request->price,
            'desc'        => $request->desc,
            'image'       => $imagePath,
            'status'      => $request->status,
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kateqoriya və ilk məhsul uğurla əlavə edildi!');
    }

    // Admin Panel: Kateqoriya redaktə etmə səhifəsi
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    // Kateqoriyanı bazada yeniləyir
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'category_name' => 'required|string|max:255|unique:categories,name,' . $category->id,
        ]);

        $category->update([
            'name' => $request->category_name,
            'slug' => Str::slug($request->category_name)
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kateqoriya adı uğurla yeniləndi!');
    }

    // Kateqoriyanı sistemdən silir (Məhsulları ilə birlikdə)
    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        // Kateqoriyaya aid bütün məhsulları tapırıq
        $products = Product::where('category_id', $category->id)->get();

        foreach ($products as $product) {
            // Əgər məhsulun şəkli qovluqdadırsa, faylı silirik
            if ($product->image && str_contains($product->image, '/storage/')) {
                $oldPath = str_replace('/storage/', '', $product->image);
                Storage::disk('public')->delete($oldPath);
            }
            // Məhsulu silirik
            $product->delete();
        }

        // Sonda kateqoriyanın özünü silirik
        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kateqoriya və ona aid olan bütün məhsullar tamamilə silindi!');
    }
}