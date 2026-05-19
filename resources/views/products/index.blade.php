<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menyu - GustoPlatform</title>
    <!-- Tailwind CSS v4 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50/60 font-sans antialiased text-gray-800">

    <!-- 🌟 Üst Navigasiya Paneli -->
    <nav class="bg-white/80 backdrop-blur-md shadow-xs sticky top-0 z-50 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <!-- Loqo -->
                <a href="{{ route('products.index') }}" class="text-2xl font-black text-orange-600 flex items-center gap-2 tracking-tight">
                    <i class="fa-solid fa-utensils"></i> GustoPlatform
                </a>
                
                <!-- Sağ tərəf: Səbət düyməsi və Giriş/Admin keçidləri -->
                <div class="flex items-center gap-4">
                    @auth
                        @if((auth()->user()->is_admin ?? false) || (auth()->user()->role ?? '') === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="text-sm font-bold text-gray-700 hover:text-orange-600 transition flex items-center gap-1.5">
                                <i class="fa-solid fa-gauge-high"></i> Admin Panel
                            </a>
                        @endif
                    @endauth

                    <!-- 🛒 Səbət Düyməsi -->
                    <a href="{{ route('cart.index') }}" class="relative bg-orange-50 text-orange-600 hover:bg-orange-600 hover:text-white transition-all p-3 rounded-xl flex items-center justify-center shadow-xs cursor-pointer group">
                        <i class="fa-solid fa-basket-shopping text-lg group-hover:scale-110 transition-transform"></i>
                        
                        <div id="cart-badge-container">
                            @if(session('cart') && count(session('cart')) > 0)
                                <span id="cart-badge" class="absolute -top-1.5 -right-1.5 bg-red-500 text-white text-[10px] font-black h-5 w-5 rounded-full flex items-center justify-center border-2 border-white shadow-xs">
                                    {{ array_sum(array_column(session('cart'), 'quantity')) }}
                                </span>
                            @endif
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- 📋 Əsas Məzmun -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Üst Banner və Bildirişlər -->
        <div class="mb-8">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-xl mb-6 text-sm font-semibold flex items-center gap-2 shadow-xs">
                    <i class="fa-solid fa-circle-check text-base"></i> <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-600 p-4 rounded-xl mb-6 text-sm font-semibold flex items-center gap-2 shadow-xs">
                    <i class="fa-solid fa-circle-exclamation text-base"></i> <span>{{ session('error') }}</span>
                </div>
            @endif

            <h1 class="text-2xl sm:text-3xl font-black text-gray-950 tracking-tight">Dadlı Menyumuz</h1>
            <p class="text-gray-400 text-xs sm:text-sm mt-0.5">Sizin üçün seçilmiş özəl ləzzətlər və təzə desertlər.</p>
        </div>

        <!-- 📦 Kateqoriyalar və Məhsulların Yan-Yana Strukturu -->
        <div class="flex flex-col md:flex-row gap-8">
            
            <!-- 🏷️ Sol tərəf: Sabit (Sticky) Kateqoriya Menyusu -->
            <aside class="w-full md:w-64 md:shrink-0 md:sticky md:top-24 h-fit">
                <p class="hidden md:block text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Kateqoriyalar</p>
                
                <div class="flex flex-wrap md:flex-col gap-2">
                    <!-- Hamısı Düyməsi -->
                    <a href="{{ route('products.index') }}" 
                       class="px-4 py-2.5 rounded-xl font-bold text-xs sm:text-sm transition text-center md:text-left {{ !request()->has('category_id') ? 'bg-orange-600 text-white shadow-md shadow-orange-600/20' : 'bg-white border border-gray-200 text-gray-600 hover:border-orange-500 hover:text-orange-600' }}">
                         <i class="fa-solid fa-border-all mr-1 hidden md:inline"></i> Hamısı
                    </a>

                    <!-- Dinamik Kateqoriyalar -->
                    @foreach($categories as $category)
                        <a href="{{ route('products.index', ['category_id' => $category->id]) }}" 
                           class="px-4 py-2.5 rounded-xl font-bold text-xs sm:text-sm transition text-center md:text-left {{ request('category_id') == $category->id ? 'bg-orange-600 text-white shadow-md shadow-orange-600/20' : 'bg-white border border-gray-200 text-gray-600 hover:border-orange-500 hover:text-orange-600' }}">
                            <i class="fa-solid fa-bowl-food mr-1 hidden md:inline text-current/70"></i> {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            </aside>

            <!-- 🍔 Sağ tərəf: Məhsullar Siyahısı -->
            <div class="flex-1">
                @if($products->count() > 0)
                    <div class="grid grid-cols-2 md:grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
                        @foreach($products as $product)
                            
                            <div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden flex flex-col md:flex-row justify-between group hover:shadow-md hover:border-gray-200/80 transition-all duration-300 p-3 sm:p-4 gap-3 sm:gap-4">
                                
                                <!-- Məhsul Şəkli -->
                                <div class="relative overflow-hidden bg-gray-50 rounded-xl h-32 sm:h-36 md:w-36 md:h-36 shrink-0 mx-auto w-full">
                                    <img src="{{ $product->image ?? 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?q=80&w=600&auto=format&fit=crop' }}" 
                                         alt="{{ $product->name }}" 
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                </div>
                                
                                <!-- Məhsul Detalları -->
                                <div class="flex flex-col justify-between flex-1 w-full">
                                    <div>
                                        <span class="text-[9px] font-bold uppercase tracking-wider text-orange-600 bg-orange-50 px-2 py-0.5 rounded-md">
                                            {{ $product->category->name ?? 'Menyu' }}
                                        </span>
                                        <h3 class="font-extrabold text-gray-900 text-sm sm:text-base md:text-lg leading-tight mt-1.5 group-hover:text-orange-600 transition-colors line-clamp-1">
                                            {{ $product->name }}
                                        </h3>
                                        <p class="text-[11px] sm:text-xs text-gray-400 mt-1 line-clamp-2 md:line-clamp-3">
                                            {{ $product->desc ?? 'Təbii və təzə məhsullarla hazırlanmış unikal dad.' }}
                                        </p>
                                    </div>

                                    <!-- Qiymət və Səbət Düyməsi -->
                                    <div class="flex items-center justify-between gap-2 pt-3 mt-2 border-t border-gray-50">
                                        <span class="text-base sm:text-lg font-black text-gray-950 shrink-0">
                                            {{ number_format($product->price, 2) }} <span class="text-[10px] font-bold text-gray-400">AZN</span>
                                        </span>
                                        
                                        <button data-id="{{ $product->id }}" 
                                                class="add-to-cart-btn bg-gray-900 hover:bg-orange-600 text-white p-2 px-3 sm:px-4 rounded-xl font-bold text-[11px] sm:text-xs transition flex items-center gap-1 cursor-pointer active:scale-95 shadow-sm">
                                            <i class="fa-solid fa-plus text-[9px]"></i> <span class="hidden sm:inline">Səbətə At</span>
                                        </button>
                                    </div>
                                </div>

                            </div>
                        @endforeach
                    </div>
                @else
                    <!-- 📭 Boş Menyu Vəziyyəti -->
                    <div class="max-w-md mx-auto text-center py-16 bg-white rounded-3xl border border-gray-100 shadow-xs px-6">
                        <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-300 text-2xl mx-auto mb-4">
                            <i class="fa-solid fa-utensils"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900">Bu bölmədə məhsul tapılmadı</h3>
                        <p class="text-gray-400 text-xs mt-1 max-w-xs mx-auto">Seçilmiş kateqoriyaya uyğun məhsul hələ əlavə edilməyib.</p>
                        <a href="{{ route('products.index') }}" class="inline-flex text-xs font-bold text-orange-600 hover:underline mt-4">Hamısına bax</a>
                    </div>
                @endif
            </div>

        </div>
    </main>

    <!-- ⚡ Səbətə Yenilənmədən Əlavə Edən AJAX Skripti -->
    <script>
        document.querySelectorAll('.add-to-cart-btn').forEach(button => {
            button.addEventListener('click', function() {
                const productId = this.getAttribute('data-id');
                const btn = this;

                btn.disabled = true;
                const originalContent = btn.innerHTML;
                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin text-[10px]"></i>';

                fetch(`/cart/add/${productId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if(data.success) {
                        const container = document.getElementById('cart-badge-container');
                        container.innerHTML = `
                            <span id="cart-badge" class="absolute -top-1.5 -right-1.5 bg-red-500 text-white text-[10px] font-black h-5 w-5 rounded-full flex items-center justify-center border-2 border-white shadow-xs animate-pulse">
                                ${data.totalQuantity}
                            </span>
                        `;

                        btn.innerHTML = '<i class="fa-solid fa-check text-[10px]"></i>';
                        btn.classList.replace('bg-gray-900', 'bg-green-600');

                        setTimeout(() => {
                            btn.innerHTML = originalContent;
                            btn.classList.replace('bg-green-600', 'bg-gray-900');
                            btn.disabled = false;
                        }, 1200);

                    } else {
                        alert('Xəta baş verdi: ' + (data.message || 'Bilinməyən xəta'));
                        btn.innerHTML = originalContent;
                        btn.disabled = false;
                    }
                })
                .catch(err => {
                    console.error('Error:', err);
                    alert('Sistem xətası baş verdi!');
                    btn.innerHTML = originalContent;
                    btn.disabled = false;
                });
            });
        });
    </script>
</body>
</html>