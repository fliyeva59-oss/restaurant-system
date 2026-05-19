<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Müştərilər üçün bütün məhsulları və kateqoriyaları siyahılayır.
    public function index(Request $request)
    {
        if (Category::count() === 0 && Product::count() === 0) {
            $this->autoSetupMenu();
        }

        $query = Product::with('category')->where('status', 'active');

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        } elseif ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $products = $query->latest()->get();
        $categories = Category::all();
        
        $selectedCategory = $request->query('category') ?? $request->query('category_id');
        
        return view('products.index', compact('products', 'categories', 'selectedCategory'));
    }

    // Bütün məhsulların siyahısını göstərir.
    public function adminIndex()
    {
        if (Category::count() === 0 && Product::count() === 0) {
            $this->autoSetupMenu();
        }

        $products = Product::with('category')->latest()->get();
        $categories = Category::all(); 
        
        return view('admin.products.index', compact('products', 'categories'));
    }

    // Yeni məhsul əlavə etmə formunu göstərir.
    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    // Formdan gələn məlumatları yoxlayır, şəkli yükləyir və bazaya qeyd edir.
    public function store(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'price'        => 'required|numeric|min:0',
            'category_id'  => 'required|exists:categories,id',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'desc'         => 'nullable|string', 
            'status'       => 'required|in:active,inactive'
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $imagePath = '/storage/' . $path;
        }

        Product::create([
            'category_id' => $request->category_id,
            'name'        => $request->name,
            'price'       => $request->price,
            'image'       => $imagePath,
            'desc'        => $request->desc, 
            'status'      => $request->status,
        ]);

        // Sən kateqoriya səhifəsindən əlavə etdiyin üçün admini elə kateqoriyalar səhifəsinə geri qaytarırıq
        return redirect()->route('admin.categories.index')->with('success', 'Məhsul uğurla əlavə edildi!');
    }

    // Məhsul redaktə formunu göstərir.
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    // Məhsul məlumatlarını yeniləyir.
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name'         => 'required|string|max:255',
            'price'        => 'required|numeric|min:0',
            'category_id'  => 'required|exists:categories,id',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'desc'         => 'nullable|string', 
            'status'       => 'required|in:active,inactive'
        ]);

        $imagePath = $product->image;

        if ($request->hasFile('image')) {
            if ($product->image && str_contains($product->image, '/storage/')) {
                $oldPath = str_replace('/storage/', '', $product->image);
                Storage::disk('public')->delete($oldPath);
            }

            $path = $request->file('image')->store('products', 'public');
            $imagePath = '/storage/' . $path;
        }

        $product->update([
            'category_id' => $request->category_id,
            'name'        => $request->name,
            'price'       => $request->price,
            'image'       => $imagePath,
            'desc'        => $request->desc, 
            'status'      => $request->status,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Məhsul uğurla yeniləndi!');
    }

    // Məhsulu bazadan və diskdən silir.
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image && str_contains($product->image, '/storage/')) {
            $oldPath = str_replace('/storage/', '', $product->image);
            Storage::disk('public')->delete($oldPath);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Məhsul sistemdən silindi!');
    }

    // RESTORAN MENYUSU YARATMA (Test datası yükləmək üçün)
    public function setupMenu()
    {
        $this->autoSetupMenu();
        return redirect()->route('products.index')->with('success', 'Bütün menyu test datası geniş çeşidlərlə yeniləndi.');
    }

    // Daxili Avtomatik Menyu Qurucu Funksiya
    private function autoSetupMenu()
    {
        Product::query()->delete();
        Category::query()->delete();

        $breakfast = Category::create(['name' => 'Səhər Yeməkləri']);
        $burger    = Category::create(['name' => 'Burgerlər']);
        $doner     = Category::create(['name' => 'Dönərlər']);
        $kabab     = Category::create(['name' => 'Kabablar']);
        $pizza     = Category::create(['name' => 'Pizzalar']);
        $hotdishes = Category::create(['name' => 'Tava Yeməkləri & Sac']);
        $drink     = Category::create(['name' => 'İçkilər']);

        Product::create([
            'category_id' => $breakfast->id,
            'name'        => 'Klassik Azərbaycan Səhər Yeməyi',
            'price'       => 15.00,
            'desc'        => 'Kənd qatığı, şor, qaymaq, bal, nehrə yağı, pomidor-yumurta, ağ pendir və təndir çörəyi.',
            'image'       => 'https://images.unsplash.com/photo-1533089860892-a7c6f0a88666?q=80&w=600&auto=format&fit=crop',
            'status'      => 'active'
        ]);
        Product::create([
            'category_id' => $breakfast->id,
            'name'        => 'Gusto Omlet',
            'price'       => 6.50,
            'desc'        => '3 yumurta, göbələk, rəndələnmiş muzzarella pendiri, ispanaq və təzə göyərtilər ilə.',
            'image'       => 'https://images.unsplash.com/photo-1494597564530-871f2b93ac55?q=80&w=600&auto=format&fit=crop',
            'status'      => 'active'
        ]);

        Product::create([
            'category_id' => $burger->id,
            'name'        => 'Gusto Burger',
            'price'       => 11.50,
            'desc'        => 'Xüsusi ev sousu, ikiqat şirəli mal əti köftəsi, çeddar pendiri, təzə pomidor və kahı.',
            'image'       => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?q=80&w=600&auto=format&fit=crop',
            'status'      => 'active'
        ]);
        Product::create([
            'category_id' => $burger->id,
            'name'        => 'Barbekü Çiken Burger',
            'price'       => 9.00,
            'desc'        => 'Xırtıldayan toyuq filesi, tüstülü barbekü sousu, şirin turşu və xüsusi burger çörəyi.',
            'image'       => 'https://images.unsplash.com/photo-1625813506062-0aeb1d7a094b?q=80&w=600&auto=format&fit=crop',
            'status'      => 'active'
        ]);

        Product::create([
            'category_id' => $doner->id,
            'name'        => 'Ət Dönəri Çörəkdə',
            'price'       => 4.50,
            'desc'        => 'Təzə bişmiş xırtıldayan çörək, incə kəsilmiş dana əti, xüsusi sous, pomidor və turşu.',
            'image'       => 'https://images.unsplash.com/photo-1649144368995-1f9175d31ca9?q=80&w=600&auto=format&fit=crop',
            'status'      => 'active'
        ]);
        Product::create([
            'category_id' => $doner->id,
            'name'        => 'Toyuq Dönəri Lavaşda',
            'price'       => 4.00,
            'desc'        => 'İncə lavaşda qızardılmış toyuq əti, xüsusi sarımsaq sousu, kahı və kartof fri.',
            'image'       => 'https://images.unsplash.com/photo-1529193591184-b1d58069ecdd?q=80&w=600&auto=format&fit=crop',
            'status'      => 'active'
        ]);

        Product::create([
            'category_id' => $kabab->id,
            'name'        => 'Miks Kabab Seti',
            'price'       => 28.00,
            'desc'        => 'Lülə kabab, tikə kabab, toyuq kababı, antrikot. Közlənmiş pomidor və istiot ilə servis olunur.',
            'image'       => 'https://images.unsplash.com/photo-1603360946369-dc9bb6258143?q=80&w=600&auto=format&fit=crop',
            'status'      => 'active'
        ]);
        Product::create([
            'category_id' => $kabab->id,
            'name'        => 'Quzu Tikə Kababı',
            'price'       => 9.50,
            'desc'        => 'Südlü quzu əti, xüsusi marinad, soğan və nar dənələri ilə bəzədilmiş milli ləzzət.',
            'image'       => 'https://images.unsplash.com/photo-1544025162-d76694265947?q=80&w=600&auto=format&fit=crop',
            'status'      => 'active'
        ]);

        Product::create([
            'category_id' => $pizza->id,
            'name'        => 'Pizza Margarita',
            'price'       => 13.00,
            'desc'        => 'İtalyan üsulu nazik xəmir, bol muzzarella pendiri, təzə reyhan və xüsusi pomidor sousu.',
            'image'       => 'https://images.unsplash.com/photo-1513104890138-7c749659a591?q=80&w=600&auto=format&fit=crop',
            'status'      => 'active'
        ]);
        Product::create([
            'category_id' => $pizza->id,
            'name'        => 'Miks Pepperoni Pizza',
            'price'       => 16.50,
            'desc'        => 'Premium pepperoni kolbasası, acı bibər dilimləri, bol mozzarella pendiri və göbələk.',
            'image'       => 'https://images.unsplash.com/photo-1628840042765-356cda07504e?q=80&w=600&auto=format&fit=crop',
            'status'      => 'active'
        ]);

        Product::create([
            'category_id' => $hotdishes->id,
            'name'        => 'Quzu Əti Sacında',
            'price'       => 32.00,
            'desc'        => 'Sac üzərində bişən quzu əti, badımcan, kartof, rəngli bibərlər, göbələk (2-3 nəfərlik).',
            'image'       => 'https://images.unsplash.com/photo-1541518763669-27fef04b14ea?q=80&w=600&auto=format&fit=crop',
            'status'      => 'active'
        ]);
        Product::create([
            'category_id' => $hotdishes->id,
            'name'        => 'Cız-Bız Tava',
            'price'       => 12.00,
            'desc'        => 'Ənənəvi üsulla quyruq yağında qızardılmış quzu içalatı, kartof və halqa soğanlar.',
            'image'       => 'https://images.unsplash.com/photo-1565557623262-b51c2513a641?q=80&w=600&auto=format&fit=crop',
            'status'      => 'active'
        ]);

        Product::create([
            'category_id' => $drink->id,
            'name'        => 'Ev Sayğı Nanəli Limonad',
            'price'       => 4.50,
            'desc'        => 'Təbii limon şirəsi, təzə nanə yarpaqları, mineral su və buz parçaları.',
            'image'       => 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?q=80&w=600&auto=format&fit=crop',
            'status'      => 'active'
        ]);
        Product::create([
            'category_id' => $drink->id,
            'name'        => 'Coca-Cola Zero 330ml',
            'price'       => 2.50,
            'desc'        => 'Şəkərsiz, soyuq şüşə qabda servis olunan klassik sərinləşdirici içki.',
            'image'       => 'https://images.unsplash.com/photo-1622483767028-3f66f32aef97?q=80&w=600&auto=format&fit=crop',
            'status'      => 'active'
        ]);
    }
}