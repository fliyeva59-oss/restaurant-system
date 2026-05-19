<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sifariş Təsdiqləndi - GustoPlatform</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-800">

    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <a href="{{ route('products.index') }}" class="text-2xl font-bold text-orange-600 flex items-center gap-2 decoration-none">
                    <i class="fa-solid fa-utensils"></i> GustoPlatform
                </a>
            </div>
        </div>
    </nav>

    <div class="max-w-xl mx-auto px-4 mt-16 mb-16">
        <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-xl text-center">
            
            {{-- Uğurlu İkonu --}}
            <div class="w-20 h-20 bg-green-50 rounded-full flex items-center justify-center text-green-500 text-4xl mx-auto mb-6 shadow-inner animate-bounce">
                <i class="fa-solid fa-circle-check"></i>
            </div>

            <h1 class="text-3xl font-black text-gray-950 tracking-tight mb-2">Təşəkkür edirik!</h1>
            <p class="text-gray-500 text-sm max-w-sm mx-auto mb-8">Sifarişiniz uğurla qəbul edildi və anında restoranın mətbəxinə ötürüldü.</p>

            {{-- Sifariş Detalları Kartı --}}
            <div class="bg-gray-50 rounded-2xl p-5 text-left space-y-3 border border-gray-150 mb-8 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-450 font-medium">Sifariş Nömrəsi:</span>
                    <span class="font-bold text-gray-900">#{{ $order->id }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-450 font-medium">Müştəri:</span>
                    <span class="font-bold text-gray-900">{{ $order->customer_name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-450 font-medium">Sifariş Növü:</span>
                    <span class="font-bold text-gray-900">
                        {{ $order->delivery_type === 'table' ? 'Masaya Xidmət' : 'Ünvana Çatdırılma' }}
                    </span>
                </div>
                @if($order->delivery_details)
                <div class="flex justify-between">
                    <span class="text-gray-450 font-medium">Qeyd / Ünvan:</span>
                    <span class="font-bold text-gray-900 text-right max-w-[200px] truncate" title="{{ $order->delivery_details }}">
                        {{ $order->delivery_details }}
                    </span>
                </div>
                @endif
                <hr class="border-gray-200/60 my-2">
                <div class="flex justify-between items-baseline pt-1">
                    <span class="text-base font-bold text-gray-900">Ödəniləcək Məbləğ:</span>
                    <span class="text-xl font-black text-orange-600">{{ number_format($order->total_price, 2, '.', '') }} AZN</span>
                </div>
            </div>

            {{-- Hazırlanma Statusu addımı --}}
            <div class="flex items-center gap-3 bg-orange-50 border border-orange-100 rounded-xl p-4 text-orange-800 text-sm font-semibold text-left mb-8">
                <i class="fa-solid fa-fire-burner text-lg animate-pulse text-orange-600"></i>
                <div>
                    <p class="font-bold">Sifariş Hazırlanır</p>
                    <p class="text-xs text-orange-700/80 font-normal mt-0.5">Yeməkləriniz baş aşpaz tərəfindən hazırlanma mərhələsindədir.</p>
                </div>
            </div>

            {{-- Menyuya Qayıdış Düyməsi --}}
            <a href="{{ route('products.index') }}" class="block w-full bg-gray-950 hover:bg-orange-600 text-white font-bold py-4 px-4 rounded-2xl transition shadow-lg text-center text-sm decoration-none">
                Yeni Sifariş üçün Menyuya Qayıt
            </a>

        </div>
    </div>

</body>
</html>