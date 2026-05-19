<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rəqəmsal Menyu - Masa {{ $table->number }}</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-800 pb-24">

    {{-- Restoranın Üst Şəkli / Giriş Paneli --}}
    <div class="bg-gray-900 text-white px-6 py-8 text-center rounded-b-[2rem] shadow-md relative overflow-hidden">
        <div class="relative z-10 space-y-1">
            <h1 class="text-3xl font-black tracking-tight text-orange-500">Gusto Restaurant</h1>
            <p class="text-xs text-gray-400 font-medium uppercase tracking-widest">Xoş gəlmisiniz!</p>
            <div class="inline-block bg-white/10 px-4 py-1 rounded-full text-xs font-bold mt-2 border border-white/10">
                <i class="fa-solid fa-chair text-orange-400 mr-1"></i> Masa Nömrəsi: <span class="font-black text-white">{{ $table->number }}</span>
            </div>
        </div>
    </div>

    {{-- Əsas Məzmun --}}
    <main class="max-w-md mx-auto px-4 mt-6 space-y-8">

        {{-- Bildirişlər --}}
        @if(session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl flex items-center gap-2 text-sm font-bold shadow-xs">
                <i class="fa-solid fa-circle-check text-base"></i> {{ session('success') }}
            </div>
        @endif

        {{-- KATEQORİYALAR VƏ MƏHSULLAR --}}
        @foreach($categories as $category)
            @if($category->products->count() > 0)
                <div class="space-y-4">
                    <h2 class="text-lg font-black text-gray-900 border-l-4 border-orange-500 pl-2 tracking-tight">
                        {{ $category->name }}
                    </h2>

                    <div class="space-y-3">
                        @foreach($category->products as $product)
                            <div class="bg-white p-3 rounded-2xl border border-gray-100 shadow-xs flex gap-3 items-center justify-between">
                                <div class="flex gap-3 items-center">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" class="w-16 h-16 rounded-xl object-cover border border-gray-100">
                                    @else
                                        <div class="w-16 h-16 bg-gray-100 rounded-xl flex items-center justify-center text-gray-400">
                                            <i class="fa-solid fa-utensils"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <h4 class="font-bold text-gray-900 text-sm leading-snug">{{ $product->name }}</h4>
                                        <p class="text-[11px] text-gray-400 font-medium line-clamp-1 mt-0.5">{{ $product->description ?? 'Tərkibi haqqında məlumat yoxdur.' }}</p>
                                        <span class="text-sm font-black text-gray-950 block mt-1 font-mono">{{ number_format($product->price, 2) }} AZN</span>
                                    </div>
                                </div>
                                
                                {{-- Səbətə Əlavə Et Düyməsi --}}
                                <button onclick="addToCart({{ $product->id }}, '{{ $product->name }}', {{ $product->price }})" 
                                    class="bg-orange-500 hover:bg-orange-600 text-white w-9 h-9 rounded-xl flex items-center justify-center border-none shadow-sm cursor-pointer transition active:scale-90">
                                    <i class="fa-solid fa-plus text-xs"></i>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach

    </main>

    {{-- 🛒 AŞAĞI TƏRƏFDƏKİ ANLIQ SƏBƏT PANELİ (Müştəri üçün rahatlıq) --}}
    <div id="cart-panel" class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-100 p-4 shadow-xl max-w-md mx-auto rounded-t-3xl hidden z-50">
        <div class="flex justify-between items-center mb-3">
            <h3 class="text-sm font-black text-gray-900"><i class="fa-solid fa-basket-shopping text-orange-500 mr-1"></i> Səbətiniz</h3>
            <button onclick="clearCart()" class="text-xs text-red-500 bg-transparent border-0 font-bold cursor-pointer"><i class="fa-solid fa-trash-can"></i> Təmizlə</button>
        </div>

        {{-- Səbətdəki məhsulların daxili siyahısı JS tərəfindən doldurulacaq --}}
        <div id="cart-items" class="max-h-32 overflow-y-auto space-y-2 mb-4 pr-1"></div>

        {{-- Sifariş Etmə Forması --}}
        <form action="{{ route('client.submitOrder', $table->id) }}" method="POST">
            @csrf
            <input type="hidden" name="cart" id="cart-input">
            <button type="submit" class="w-full bg-gray-950 hover:bg-gray-900 text-white font-bold py-3 px-4 rounded-xl shadow-md transition text-sm border-none cursor-pointer flex justify-between items-center">
                <span>Sifarişi Tamamla</span>
                <span id="cart-total-price" class="font-mono bg-white/10 px-2.5 py-0.5 rounded-lg text-xs">0.00 AZN</span>
            </button>
        </form>
    </div>

    {{-- SƏBƏTİN JAVASCRIPT MƏNTİQİ --}}
    <script>
        let cart = [];

        function addToCart(id, name, price) {
            let existingItem = cart.find(item => item.id === id);
            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cart.push({ id: id, name: name, price: price, quantity: 1 });
            }
            updateCartUI();
        }

        function changeQuantity(id, change) {
            let item = cart.find(item => item.id === id);
            if (item) {
                item.quantity += change;
                if (item.quantity <= 0) {
                    cart = cart.filter(i => i.id !== id);
                }
            }
            updateCartUI();
        }

        function clearCart() {
            cart = [];
            updateCartUI();
        }

        function updateCartUI() {
            const cartPanel = document.getElementById('cart-panel');
            const cartItemsContainer = document.getElementById('cart-items');
            const cartTotalPrice = document.getElementById('cart-total-price');
            const cartInput = document.getElementById('cart-input');

            if (cart.length === 0) {
                cartPanel.classList.add('hidden');
                return;
            }

            cartPanel.classList.remove('hidden');
            cartItemsContainer.innerHTML = '';
            let total = 0;

            cart.forEach(item => {
                total += item.price * item.quantity;
                cartItemsContainer.innerHTML += `
                    <div class="flex justify-between items-center bg-gray-50 p-2 rounded-xl border border-gray-100 text-xs">
                        <div class="font-bold text-gray-800">${item.name}</div>
                        <div class="flex items-center gap-2">
                            <button onclick="changeQuantity(${item.id}, -1)" class="w-5 h-5 bg-gray-200 border-0 rounded-md font-bold cursor-pointer text-center text-gray-700">-</button>
                            <span class="font-mono font-bold">${item.quantity}</span>
                            <button onclick="changeQuantity(${item.id}, 1)" class="w-5 h-5 bg-gray-200 border-0 rounded-md font-bold cursor-pointer text-center text-gray-700">+</button>
                            <span class="font-mono font-bold ml-2 text-gray-900">${(item.price * item.quantity).toFixed(2)} AZN</span>
                        </div>
                    </div>
                `;
            });

            cartTotalPrice.innerText = total.toFixed(2) + ' AZN';
            cartInput.value = JSON.stringify(cart);
        }
    </script>

</body>
</html>