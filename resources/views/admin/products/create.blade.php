<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yeni Məhsul Əlavə Et - GustoAdmin</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-800">

    <div class="max-w-2xl mx-auto px-4 mt-12 mb-16">
        
        <!-- Geri Qayıtmaq Linki -->
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-gray-500 hover:text-gray-900 transition mb-6">
            <i class="fa-solid fa-arrow-left"></i> Panelə Qayıt
        </a>

        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-xl space-y-6">
            <div>
                <h1 class="text-2xl font-black text-gray-950 tracking-tight">Menyuya Yeni Məhsul Əlavə Et</h1>
                <p class="text-sm text-gray-500 font-medium mt-1">Yeni yemək, içki və ya şirniyyat məlumatlarını daxil edin.</p>
            </div>

            <!-- Xətaların göstərilməsi -->
            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl text-xs space-y-1">
                    @foreach ($errors->all() as $error)
                        <p><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <!-- FORM -->
            <form action="{{ route('admin.products.store') }}" method="POST" class="space-y-5">
                @csrf

                <!-- Məhsulun Adı -->
                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Məhsulun Adı</label>
                    <input type="text" name="name" id="name" required placeholder="Məs: Sezar Salatı, Dönər, Moxito" value="{{ old('name') }}"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-orange-500 bg-gray-50/50 text-sm font-medium">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Qiyməti -->
                    <div>
                        <label for="price" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Qiyməti (AZN)</label>
                        <input type="number" step="0.01" name="price" id="price" required placeholder="Məs: 12.50" value="{{ old('price') }}"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-orange-500 bg-gray-50/50 text-sm font-medium">
                    </div>

                    <!-- Kateqoriyası -->
                    <div>
                        <label for="category_id" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Kateqoriya</label>
                        <select name="category_id" id="category_id" required
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-orange-500 bg-gray-50/50 text-sm font-medium appearance-none">
                            <option value="">Kateqoriya seçin...</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Şəkil Linki -->
                <div>
                    <label for="image_url" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Şəkil URL (Unsplash və s.)</label>
                    <input type="url" name="image_url" id="image_url" placeholder="https://example.com/yemək-sekli.jpg" value="{{ old('image_url') }}"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-orange-500 bg-gray-50/50 text-sm font-medium">
                </div>

                <!-- Təsviri / Tərkibi -->
                <div>
                    <label for="description" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Məhsulun Tərkibi / Təsviri</label>
                    <textarea name="description" id="description" rows="4" placeholder="Yeməyin tərkibindəki ərzaqları və ya qısa təsvirini yazın..."
                              class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-orange-500 bg-gray-50/50 text-sm font-medium">{{ old('description') }}</textarea>
                </div>

                <!-- Təsdiqlə Düyməsi -->
                <button type="submit" class="w-full bg-orange-600 hover:bg-orange-700 text-white font-bold py-3.5 px-4 rounded-xl transition shadow-lg shadow-orange-600/20 text-sm cursor-pointer">
                    Məhsulu Menyuya Əlavə Et <i class="fa-solid fa-plus ml-1"></i>
                </button>
            </form>
        </div>
    </div>

</body>
</html>