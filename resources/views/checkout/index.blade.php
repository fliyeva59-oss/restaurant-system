<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sifarişi Tamamla - GustoPlatform</title>
    <!-- Köhnə css scripti yeniləndi -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Düymənin kliklənməsini heç bir CSS elementinin maneə törətməməsi üçün xüsusi stil */
        .force-click {
            pointer-events: auto !important;
            z-index: 9999 !important;
            cursor: pointer !important;
        }
    </style>
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-800">

    <!-- Üst Navigasiya -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <a href="{{ route('products.index') }}" class="text-2xl font-bold text-orange-600 flex items-center gap-2">
                    <i class="fa-solid fa-utensils"></i> GustoPlatform
                </a>
                <a href="{{ route('cart.index') }}" class="text-sm font-semibold text-gray-600 hover:text-orange-600 transition flex items-center gap-2">
                    <i class="fa-solid fa-basket-shopping"></i> Səbətə Qayıt
                </a>
            </div>
        </div>
    </nav>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 mb-16">
        <h1 class="text-3xl font-black text-gray-950 tracking-tight mb-8">Sifarişi Rəsmiləşdir</h1>

        <!-- ⚠️ Server Xətaları -->
        @if ($errors->any())
            <div class="bg-red-100 border-2 border-red-400 text-red-900 p-4 rounded-xl mb-6">
                <p class="font-bold mb-2"><i class="fa-solid fa-triangle-exclamation"></i> Xətalar baş verdi:</p>
                <ul class="list-disc pl-5 space-y-1 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 border-2 border-red-400 text-red-900 p-4 rounded-xl mb-6">
                {{ session('error') }}
            </div>
        @endif

        <!-- FORM TEQİ HƏR ŞEYİ ƏHATƏ EDİR -->
        <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
                
                <!-- Sol Tərəf: Məlumatlar -->
                <div class="lg:col-span-2 bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-sm space-y-6">
                    
                    <!-- Ad Soyad -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Adınız və Soyadınız *</label>
                        <input type="text" name="customer_name" value="{{ old('customer_name', auth()->user()->name ?? '') }}" required
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-orange-500 bg-gray-50 text-sm">
                    </div>

                    <!-- Telefon Nömrəsi -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Telefon Nömrəniz *</label>
                        <input type="text" name="customer_phone" value="{{ old('customer_phone') }}" placeholder="+994 (XX) XXX-XX-XX" required
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-orange-500 bg-gray-50 text-sm">
                    </div>

                    <!-- Sifariş növü -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-3">Sifarişin Növü *</label>
                        <div class="grid grid-cols-2 gap-4">
                            <label class="border border-gray-200 rounded-2xl p-4 flex items-center gap-3 cursor-pointer hover:border-orange-500 transition bg-gray-50">
                                <input type="radio" name="delivery_type" value="table" {{ old('delivery_type', 'table') == 'table' ? 'checked' : '' }} onchange="toggleDeliveryDetails(this.value)">
                                <div>
                                    <span class="block font-bold text-sm text-gray-900">Masaya Sifariş</span>
                                </div>
                            </label>

                            <label class="border border-gray-200 rounded-2xl p-4 flex items-center gap-3 cursor-pointer hover:border-orange-500 transition bg-gray-50">
                                <input type="radio" name="delivery_type" value="delivery" {{ old('delivery_type') == 'delivery' ? 'checked' : '' }} onchange="toggleDeliveryDetails(this.value)">
                                <div>
                                    <span class="block font-bold text-sm text-gray-900">Çatdırılma</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Ödəniş üsulu -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-3">Ödəniş Üsulu *</label>
                        <div class="grid grid-cols-1 gap-3">
                            
                            <label class="flex items-center gap-3 p-4 bg-gray-50 border border-gray-200 rounded-2xl cursor-pointer hover:border-orange-500 transition">
                                <input type="radio" name="payment_method" value="cash" {{ old('payment_method', 'cash') == 'cash' ? 'checked' : '' }} required>
                                <span class="text-sm font-semibold text-gray-800"><i class="fa-solid fa-money-bill-wave text-green-600 mr-1"></i> Nağd (Masada Ödəniş)</span>
                            </label>

                            <label class="flex items-center gap-3 p-4 bg-gray-50 border border-gray-200 rounded-2xl cursor-pointer hover:border-orange-500 transition">
                                <input type="radio" name="payment_method" value="terminal" {{ old('payment_method') == 'terminal' ? 'checked' : '' }} required>
                                <span class="text-sm font-semibold text-gray-800"><i class="fa-solid fa-credit-card text-blue-600 mr-1"></i> POS Terminal (Masada Kartla)</span>
                            </label>

                            <label class="flex items-center gap-3 p-4 bg-gray-50 border border-gray-200 rounded-2xl cursor-pointer hover:border-orange-500 transition">
                                <input type="radio" name="payment_method" value="online" {{ old('payment_method') == 'online' ? 'checked' : '' }} required>
                                <span class="text-sm font-semibold text-gray-800"><i class="fa-solid fa-globe text-orange-600 mr-1"></i> Onlayn Kartla Ödəniş (Yönləndirmə)</span>
                            </label>

                        </div>
                    </div>

                    <!-- Detallar -->
                    <div>
                        <label id="details-label" class="block text-sm font-bold text-gray-700 mb-2">Masa Nömrəsi *</label>
                        <textarea name="delivery_details" id="delivery_details" rows="3" required placeholder="Masa nömrəsini yazın..." class="w-full px-4 py-3 border border-gray-200 rounded-xl bg-gray-50 text-sm">{{ old('delivery_details') }}</textarea>
                    </div>

                </div>

                <!-- Sağ Tərəf: Xülasə və Mütləq İşləyən Düymə -->
                <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm space-y-4">
                    <h3 class="text-base font-bold text-gray-900 border-b pb-3">Sifariş Xülasəsi</h3>
                    <div class="space-y-3">
                        @php $total = 0; @endphp
                        @if(!empty($cart))
                            @foreach($cart as $id => $details)
                                @php $total += $details['price'] * $details['quantity']; @endphp
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">{{ $details['name'] }} x{{ $details['quantity'] }}</span>
                                    <span class="font-bold text-gray-900">{{ number_format($details['price'] * $details['quantity'], 2) }} AZN</span>
                                </div>
                            @endforeach
                        @endif
                    </div>
                    
                    <hr>
                    <div class="flex justify-between items-baseline">
                        <span class="text-sm font-bold">Yekun</span>
                        <span class="text-xl font-black text-orange-600">{{ number_format($total, 2) }} AZN</span>
                    </div>

                    <!-- 🔥 ARTIQ BU DÜYMƏ STRUKTURUNDA XƏTA EHTİMALI 0-DIR -->
                    <button type="button" onclick="submitOrderForm()" id="main-submit-btn" class="force-click w-full mt-2 bg-orange-600 hover:bg-orange-700 text-white font-bold py-4 px-4 rounded-xl transition text-base text-center block shadow-md">
                        Sifarişi Təsdiqlə <i class="fa-solid fa-arrow-right ml-1"></i>
                    </button>
                </div>

            </div>
        </form>
    </div>

    <script>
    function toggleDeliveryDetails(value) {
        const label = document.getElementById('details-label');
        const textarea = document.getElementById('delivery_details');
        if (value === 'table') {
            label.innerText = 'Masa Nömrəsi *';
            textarea.placeholder = 'Əyləşdiyiniz masa nömrəsini qeyd edin (məs: Masa 12)';
        } else {
            label.innerText = 'Çatdırılma Ünvanı *';
            textarea.placeholder = 'Yeməyin çatdırılacağı tam ünvanı daxil edin...';
        }
    }

    // 🚀 Brauzerin bütün bloklamalarını qıran birbaşa JS göndərmə funksiyası
    function submitOrderForm() {
        const form = document.getElementById('checkout-form');
        const btn = document.getElementById('main-submit-btn');
        
        // HTML validasiyasını yoxlayırıq (Boş xana qalıbsa brauzer özü xəbərdarlıq edəcək)
        if (form.checkValidity()) {
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i> Göndərilir...';
            btn.style.opacity = "0.5";
            btn.style.pointerEvents = "none";
            
            // Formanı birbaşa backend-ə göndəririk
            form.submit();
        } else {
            // Əgər formda doldurulmayan vacib yer varsa, brauzerin öz xəta mexanizmini tetikliyin
            form.reportValidity();
        }
    }

    window.onload = function() {
        const selectedDelivery = document.querySelector('input[name="delivery_type"]:checked');
        if(selectedDelivery) {
            toggleDeliveryDetails(selectedDelivery.value);
        }
    }
    </script>
</body>
</html>