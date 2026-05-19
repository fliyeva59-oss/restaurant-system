@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">
    <div class="mb-6">
        <a href="{{ route('admin.products.index') }}" class="text-xs font-bold text-gray-400 hover:text-gray-900 transition">⬅️ Siyahıya Qayıt</a>
        <h1 class="text-2xl font-black text-gray-950 tracking-tight mt-2">Məhsulu Redaktə Et</h1>
    </div>

    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-gray-100 shadow-sm">
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')
            
            <!-- Məhsul Adı -->
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Məhsulun Adı</label>
                <input type="text" name="name" value="{{ $product->name }}" required class="w-full border border-gray-200 rounded-xl p-3 text-sm focus:border-orange-500 outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Kateqoriya Seçimi -->
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Kateqoriyası</label>
                    <select name="category_id" required class="w-full border border-gray-200 rounded-xl p-3 text-sm focus:border-orange-500 outline-none bg-white">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Qiymət -->
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Qiyməti (AZN)</label>
                    <input type="number" step="0.01" name="price" value="{{ $product->price }}" required class="w-full border border-gray-200 rounded-xl p-3 text-sm focus:border-orange-500 outline-none">
                </div>
            </div>

            <!-- Təsvir / Açıqlama -->
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Məhsul Haqqında Açıqlama</label>
                <textarea name="description" rows="3" class="w-full border border-gray-200 rounded-xl p-3 text-sm focus:border-orange-500 outline-none">{{ $product->description }}</textarea>
            </div>

            <!-- Cari Şəkil Önbaxışı və Yeni Şəkil -->
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Məhsulun Şəkli</label>
                @if($product->image)
                    <div class="mb-3 w-32 h-32 rounded-xl overflow-hidden border border-gray-100">
                        <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full object-cover">
                    </div>
                @endif
                <input type="file" name="image" accept="image/*" class="w-full border border-gray-200 rounded-xl p-3 text-sm focus:border-orange-500 outline-none bg-gray-50">
                <p class="text-gray-400 text-[11px] mt-1">Dəyişdirmək istəmirsinizsə, boş buraxın.</p>
            </div>

            <!-- Düymə -->
            <button type="submit" class="w-full bg-orange-600 hover:bg-orange-700 text-white font-bold py-4 px-6 rounded-xl text-sm transition shadow-sm cursor-pointer">
                
            </button>
        </form>
    </div>
</div>
@endsection