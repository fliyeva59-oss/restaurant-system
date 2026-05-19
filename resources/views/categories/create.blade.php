<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yeni Kateqoriya - Admin</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-800">

    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 mb-16">
        <!-- Geri Düyməsi -->
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-gray-500 hover:text-orange-600 transition mb-6">
            <i class="fa-solid fa-arrow-left"></i> Admin Panelə Qayıt
        </a>

        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-sm">
            <div class="mb-6">
                <h1 class="text-2xl font-black text-gray-900 tracking-tight">Yeni Kateqoriya Əlavə Et</h1>
                <p class="text-sm text-gray-400 mt-1">Menyuda yeməkləri qruplaşdırmaq üçün yeni bölmə yaradın.</p>
            </div>

            <!-- Bildirişlər -->
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 text-sm flex items-center gap-2">
                    <i class="fa-solid fa-circle-check"></i> <span>{{ session('success') }}</span>
                </div>
            @endif

            <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-bold text-gray-700 mb-2">Kateqoriya Adı</label>
                    <input type="text" name="name" id="name" required placeholder="Məs: Burgerlər, İçkilər, Şirniyyatlar"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-orange-500 bg-gray-50/50 text-sm @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full bg-orange-600 hover:bg-orange-700 text-white font-bold py-3.5 px-4 rounded-xl transition shadow-lg shadow-orange-600/20 text-sm cursor-pointer">
                    Kateqoriyanı Yarat <i class="fa-solid fa-plus ml-1"></i>
                </button>
            </form>
        </div>
    </div>

</body>
</html>