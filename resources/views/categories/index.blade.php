@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col md:flex-row gap-8">
        
        <!-- ➕ Sol Tərəf: Yeni Kateqoriya Əlavə Et -->
        <div class="w-full md:w-1/3 bg-white p-6 rounded-2xl border border-gray-100 shadow-sm h-fit">
            <h2 class="text-xl font-black text-gray-900 mb-4">Yeni Kateqoriya</h2>
            
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Kateqoriya Adı</label>
                    <input type="text" name="name" required class="w-full border border-gray-200 rounded-xl p-3 text-sm focus:border-orange-500 focus:ring-1 focus:ring-orange-500 outline-none" placeholder="Məs: Desertlər">
                </div>
                <button type="submit" class="w-full bg-orange-600 hover:bg-orange-700 text-white font-bold py-3 px-4 rounded-xl text-sm transition shadow-sm cursor-pointer">
                    <i class="fa-solid fa-plus mr-1"></i> Əlavə Et
                </button>
            </form>
        </div>

        <!-- 📋 Sağ Tərəf: Kateqoriyaların Cədvəli -->
        <div class="flex-1 bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <h2 class="text-xl font-black text-gray-900 mb-4">Mövcud Kateqoriyalar</h2>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-100 text-xs font-bold text-gray-400 uppercase">
                            <th class="py-3 px-4">ID</th>
                            <th class="py-3 px-4">Adı</th>
                            <th class="py-3 px-4 text-right">Əməliyyatlar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 text-sm font-medium text-gray-700">
                        @foreach($categories as $category)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="py-3 px-4 text-gray-400">#{{ $category->id }}</td>
                                <td class="py-3 px-4 font-bold text-gray-900">{{ $category->name }}</td>
                                <td class="py-3 px-4 text-right flex justify-end gap-2">
                                    <!-- Silmə Düyməsi -->
                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Bu kateqoriyanı silmək istədiyinizdən əminsiniz? Əlaqəli məhsullar silinə bilər!')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:bg-red-50 p-2 rounded-lg transition cursor-pointer">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection