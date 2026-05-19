<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <title>Ödəniş Mərhələsi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-md mx-auto bg-white p-6 rounded-3xl shadow-xl border mt-10 space-y-6">
        
        <div class="text-center border-b pb-4">
            <h2 class="text-xl font-black text-orange-600">GustoPlatform Ödəniş</h2>
            <p class="text-sm text-gray-500 mt-1">Sifarişiniz qeydə alındı, zəhmət olmasa ödəniş üsulunu seçin.</p>
        </div>

        <div class="bg-gray-50 p-4 rounded-xl flex justify-between items-center text-sm">
            <span class="font-bold text-gray-700">Sifariş ID: #{{ $order->id }}</span>
            <span class="text-lg font-black text-orange-600">{{ number_format($order->total_price, 2) }} AZN</span>
        </div>

        <form action="{{ route('checkout.process_payment', $order->id) }}" method="POST" id="final-form">
            @csrf
            <div class="space-y-4">
                
                <label class="flex items-center gap-3 p-4 border rounded-xl cursor-pointer bg-gray-50 hover:border-orange-500">
                    <input type="radio" name="payment_method" value="cash" checked onclick="toggleCardArea(false)">
                    <span class="text-sm font-bold text-gray-800"><i class="fa-solid fa-money-bill text-green-600 mr-1"></i> Nağd Ödəniş</span>
                </label>

                <label class="flex items-center gap-3 p-4 border rounded-xl cursor-pointer bg-gray-50 hover:border-orange-500">
                    <input type="radio" name="payment_method" value="terminal" onclick="toggleCardArea(false)">
                    <span class="text-sm font-bold text-gray-800"><i class="fa-solid fa-credit-card text-blue-600 mr-1"></i> POS Terminal</span>
                </label>

                <label class="flex items-center gap-3 p-4 border rounded-xl cursor-pointer bg-gray-50 hover:border-orange-500">
                    <input type="radio" name="payment_method" value="online" id="select-online" onclick="toggleCardArea(true)">
                    <span class="text-sm font-bold text-gray-800"><i class="fa-solid fa-globe text-orange-600 mr-1"></i> Onlayn Kartla Ödəniş</span>
                </label>

                <!-- DİNAMİK OLARAQ AÇILAN KART SAHƏSİ -->
                <div id="card-fields" class="hidden border-t pt-4 space-y-3">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Kart Nömrəsi</label>
                        <input type="text" name="card_number" id="c_num" placeholder="4132 4300 0000 0000" class="w-full p-2.5 border rounded-lg text-sm font-semibold tracking-widest">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Bitmə Tarixi</label>
                            <input type="text" name="card_expiry" id="c_exp" placeholder="AA/YY" class="w-full p-2.5 border rounded-lg text-sm text-center font-semibold">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">CVC</label>
                            <input type="password" name="card_cvc" id="c_cvc" placeholder="***" class="w-full p-2.5 border rounded-lg text-sm text-center font-semibold">
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full bg-green-600 text-white font-bold py-3.5 rounded-xl shadow-lg mt-4 cursor-pointer hover:bg-green-700">
                    Sifarişi Tamamla
                </button>
            </div>
        </form>
    </div>

    <script>
    function toggleCardArea(show) {
        const area = document.getElementById('card-fields');
        const num = document.getElementById('c_num');
        const exp = document.getElementById('c_exp');
        const cvc = document.getElementById('c_cvc');
        
        if (show) {
            area.classList.remove('hidden');
            num.required = true;
            exp.required = true;
            cvc.required = true;
        } else {
            area.classList.add('hidden');
            num.required = false;
            num.value = "";
            exp.required = false;
            exp.value = "";
            cvc.required = false;
            cvc.value = "";
        }
    }
    </script>
</body>
</html>