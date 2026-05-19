<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menyu Məhsulları - GustoAdmin</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-800">
    <div class="flex min-h-screen">
        <!-- Sol Menyu -->
        <aside class="w-64 bg-gray-900 text-gray-200 hidden md:flex flex-col justify-between p-4 shrink-0">
            <div class="space-y-6">
                <div class="text-xl font-black text-orange-500 px-3 flex items-center gap-2">
                    <i class="fa-solid fa-chart-pie"></i> GustoAdmin
                </div>
                <nav class="space-y-1 text-sm font-semibold">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 text-gray-400 hover:bg-gray-800 hover:text-white rounded-xl transition decoration-none">
                        <i class="fa-solid fa-house"></i> Dashboard
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-3 py-2.5 text-gray-400 hover:bg-gray-800 hover:text-white rounded-xl transition decoration-none">
                        <i class="fa-solid fa-tags"></i> Kateqoriyalar
                    </a>
                    <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 px-3 py-2.5 bg-gray-800 text-white rounded-xl transition decoration-none">
                        <i class="fa-solid fa-burger text-orange-500"></i> Məhsullar
                    </a>
                </nav>
            </div>
        </aside>

        <!-- Əsas Hissə -->
        <main class="flex-1 p-6 md:p-10 max-w-7xl mx-auto w-full space-y-8">
            <div>
                <h1 class="text-3xl font-black text-gray-950 tracking-tight">Menyu Məhsulları</h1>
                <p class="text-sm text-gray-500 font-medium mt-1">Aktiv təqdim edilən təamlar və qiymətlər.</p>
            </div>

            @if(session('success'))
                <div class="bg-emerald-50 text-emerald-600 p-4 rounded-xl font-semibold text-sm">{{ session('success') }}</div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Məhsul Siyahısı -->
                <div class="lg:col-span-2 bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-gray-100"><h3 class="font-bold text-gray-900">Məhsul Siyahısı</h3></div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-100 text-gray-400 font-bold text-xs uppercase tracking-wider">
                                    <th class="p-4">Məhsul</th>
                                    <th class="p-4">Kateqoriya</th>
                                    <th class="p-4">Qiymət</th>
                                    <th class="p-4">Status</th>
                                    <th class="p-4 text-right">Sil</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 font-medium text-gray-700">
                                @forelse($products as $product)
                                    <tr>
                                        <td class="p-4">
                                            <div class="font-bold text-gray-900">{{ $product->name }}</div>
                                            <div class="text-xs text-gray-400">{{ $product->description ?? 'Təsvir yoxdur' }}</div>
                                        </td>
                                        <td class="p-4"><span class="bg-gray-100 text-gray-600 px-2 py-1 rounded-md text-xs font-bold">{{ $product->category->name }}</span></td>
                                        <td class="p-4 font-bold text-gray-950">{{ number_format($product->price, 2) }} AZN</td>
                                        <td class="p-4">
                                            <span class="text-xs px-2 py-1 rounded-md font-bold {{ $product->status == 'active' ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-600' }}">
                                                {{ $product->status == 'active' ? 'Aktiv' : 'Passiv' }}
                                            </span>
                                        </td>
                                        <td class="p-4 text-right">
                                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Bu məhsulu menyudan silmək istəyirsiniz?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="text-red-500 hover:text-red-700 bg-transparent border-0 cursor-pointer"><i class="fa-solid fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="p-8 text-center text-gray-400">Menyuda heç bir məhsul yoxdur.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Yeni Məhsul Formu -->
                <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm h-fit space-y-4">
                    <h3 class="font-bold text-gray-900">Yeni Məhsul Əlavə Et</h3>
                    <form action="{{ route('admin.products.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold uppercase text-gray-400 mb-2">Məhsulun Adı *</label>
                            <input type="text" name="name" required class="w-full p-3 border border-gray-200 rounded-xl focus:outline-none focus:border-orange-500 font-medium" placeholder="Məs: Sezar Salatı">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-gray-400 mb-2">Kateqoriya *</label>
                            <select name="category_id" required class="w-full p-3 border border-gray-200 rounded-xl bg-white focus:outline-none focus:border-orange-500 font-medium">
                                <option value="">Kateqoriya seçin</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-gray-400 mb-2">Qiymət (AZN) *</label>
                            <input type="number" step="0.01" name="price" required class="w-full p-3 border border-gray-200 rounded-xl focus:outline-none focus:border-orange-500 font-medium" placeholder="0.00">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-gray-400 mb-2">Status</label>
                            <select name="status" class="w-full p-3 border border-gray-200 rounded-xl bg-white focus:outline-none focus:border-orange-500 font-medium">
                                <option value="active">Aktiv (Menyuda görünsün)</option>
                                <option value="inactive">Passiv (Gizlədilsin)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-gray-400 mb-2">Təsvir / Tərkibi</label>
                            <textarea name="description" rows="3" class="w-full p-3 border border-gray-200 rounded-xl focus:outline-none focus:border-orange-500 font-medium" placeholder="Məhsul haqqında qısa məlumat..."></textarea>
                        </div>
                        <button type="submit" class="w-full bg-orange-500 text-white p-3 rounded-xl font-bold shadow-md hover:bg-orange-600 transition cursor-pointer border-0">Menyuya Əlavə Et</button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>