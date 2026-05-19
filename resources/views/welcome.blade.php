<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GustoPlatform - Restoran İdarəetmə Sistemi</title>
    <!-- Tailwind CSS modern versiya -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <!-- FontAwesome İkonlar üçün -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans antialiased">

    <!-- Üst Navigasiya Paneli -->
    <nav class="bg-white/80 backdrop-blur-md shadow-sm sticky top-0 z-50 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center">
                    <span class="text-2xl font-extrabold text-orange-600 tracking-wide flex items-center gap-2">
                        <i class="fa-solid fa-utensils"></i> GustoPlatform
                    </span>
                </div>
                
                <!-- Sağ tərəf: Giriş / Qeydiyyat / Panel -->
                <div class="flex items-center space-x-4">
                    @if (Route::has('login'))
                        @auth
                            <!-- Əsl Admin Dashboard Marşrutu -->
                            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-white bg-orange-600 hover:bg-orange-700 px-5 py-2.5 rounded-xl transition shadow-sm shadow-orange-200">
                                <i class="fa-solid fa-gauge-high"></i> Panelə Keç
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-medium text-gray-700 hover:text-orange-600 transition">Daxil Ol</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="text-sm font-medium text-white bg-gray-900 hover:bg-gray-800 px-4 py-2 rounded-lg transition shadow-sm">Qeydiyyat</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Əsas Hero Bölməsi -->
    <header class="relative bg-gradient-to-r compression bg-gray-900 text-white py-28 px-4 overflow-hidden min-h-[85vh] flex items-center">
        <!-- Arxa fon şəkli overlay ilə -->
        <div class="absolute inset-0 opacity-40 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=1500&q=80');"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-transparent to-transparent"></div>
        
        <div class="relative max-w-4xl mx-auto text-center z-10">
            
            <!--  (İtalyanca məna və harmoniya) -->
            <div class="mb-8 inline-block animate-fade-in">
                <div class="flex items-center justify-center gap-3 bg-white/5 border border-white/10 backdrop-blur-md px-5 py-2.5 rounded-full shadow-2xl">
                    <span class="w-1.5 h-1.5 rounded-full bg-orange-500 shadow-md shadow-orange-500/50"></span>
                    <p class="text-xs uppercase tracking-[0.2em] text-gray-300 font-medium">
                        <span class="text-orange-400 font-bold tracking-normal italic font-serif text-sm mr-1">Il Gusto</span> 
                        — Dadın və Zövqün Rəqəmsal Harmoniyası
                    </p>
                    <span class="w-1.5 h-1.5 rounded-full bg-orange-500 shadow-md shadow-orange-500/50"></span>
                </div>
            </div>

            <h1 class="text-4xl sm:text-6xl font-black tracking-tight mb-6 leading-tight">
                Dadlı Təamlar, <br><span class="text-orange-500">Rəqəmsal Xidmət</span>
            </h1>
            <p class="text-lg sm:text-xl text-gray-300 max-w-2xl mx-auto mb-10 leading-relaxed">
                Növbədə gözləmədən menyunu araşdırın, səbətinizi doldurun və dərhal sifariş edin. Arzuladığınız masanı öncədən planlayın!
            </p>
            
            <!-- İşlək Düymələr -->
            <div class="flex flex-col sm:flex-row justify-center gap-4 max-w-md mx-auto">
                <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center gap-2 bg-orange-500 hover:bg-orange-600 text-white font-bold px-8 py-4 rounded-2xl shadow-xl shadow-orange-500/20 transition transform hover:-translate-y-0.5 text-base">
                    <i class="fa-solid fa-pizza-slice"></i> Menyuya Bax & Sifariş Et
                </a>
                <a href="{{ route('reservation.index') }}" class="inline-flex items-center justify-center gap-2 bg-white/10 hover:bg-white/20 backdrop-blur-md text-white font-bold px-8 py-4 rounded-2xl shadow-lg border border-white/20 transition transform hover:-translate-y-0.5 text-base">
                    <i class="fa-regular fa-calendar-check"></i> Masa Rezerv Et
                </a>
            </div>
        </div>
    </header>

    <!-- Mini Xidmətlər Bölməsi -->
    <section class="py-12 bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center md:text-left">
                <div class="flex flex-col md:flex-row items-center gap-4">
                    <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center text-orange-600 text-xl shrink-0">
                        <i class="fa-solid fa-fire-burner"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 text-base">Sürətli Mətbəx</h3>
                        <p class="text-sm text-gray-500 mt-0.5">Sifarişiniz birbaşa aşpazın panelinə ötürülür.</p>
                    </div>
                </div>
                <div class="flex flex-col md:flex-row items-center gap-4">
                    <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center text-orange-600 text-xl shrink-0">
                        <i class="fa-solid fa-route"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 text-base">Canlı Status İzləmə</h3>
                        <p class="text-sm text-gray-500 mt-0.5">Hazırlanır və göndərildi mərhələlərini anlıq görün.</p>
                    </div>
                </div>
                <div class="flex flex-col md:flex-row items-center gap-4">
                    <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center text-orange-600 text-xl shrink-0">
                        <i class="fa-solid fa-chair"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 text-base">Dəqiq Vaxt Planlama</h3>
                        <p class="text-sm text-gray-500 mt-0.5">Masanızı istədiyiniz saat intervalına rezerv edin.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Alt Hissə -->
    <footer class="bg-gray-900 text-gray-500 py-6 border-t border-gray-800 text-center text-sm">
        <p>&copy; 2026 GustoPlatform. Bütün hüquqlar qorunur.</p>
    </footer>

</body>
</html>