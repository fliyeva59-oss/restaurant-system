<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Səbətim - GustoPlatform</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link class="preload" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-800">

    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <a href="{{ route('products.index') }}" class="text-2xl font-bold text-orange-600 flex items-center gap-2 decoration-none">
                    <i class="fa-solid fa-utensils"></i> GustoPlatform
                </a>
                
                <a href="{{ route('products.index') }}" class="text-sm font-semibold text-gray-600 hover:text-orange-600 transition flex items-center gap-2 decoration-none">
                    <i class="fa-solid fa-arrow-left"></i> Menyuya Qayıt
                </a>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 mb-16" id="cart-container">
        
        @if(session('error'))
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-2xl flex items-center gap-3 shadow-2xs text-sm font-semibold">
                <i class="fa-solid fa-triangle-exclamation text-base"></i> {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-2xl shadow-2xs text-sm font-semibold">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <h1 class="text-3xl font-black text-gray-950 tracking-tight mb-8 flex items-center gap-3">
            <i class="fa-solid fa-basket-shopping text-orange-600"></i> Səbətim
        </h1>

        @if(session('cart') && count(session('cart')) > 0)
            @php $total = 0; @endphp
            
            <div id="cart-main-grid" class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
                
                {{-- Sol tərəf: Səbətdəki məhsulların siyahısı --}}
                <div class="lg:col-span-2 space-y-4" id="cart-items-wrapper">
                    @foreach(session('cart') as $id => $details)
                        @php $total += $details['price'] * $details['quantity']; @endphp
                        
                        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-gray-100 shadow-sm flex flex-col sm:flex-row justify-between items-center gap-4 transition hover:shadow-md cart-item-row" data-id="{{ $id }}" data-price="{{ $details['price'] }}">
                            
                            <div class="flex items-center gap-4 w-full sm:w-auto">
                                <img src="{{ $details['image'] ?? 'https://via.placeholder.com/80' }}" 
                                     alt="{{ $details['name'] }}" 
                                     class="w-20 h-20 object-cover rounded-xl border border-gray-100 shadow-xs shrink-0">
                                <div>
                                    <h3 class="font-bold text-gray-900 text-base sm:text-lg leading-tight">{{ $details['name'] }}</h3>
                                    <p class="text-orange-600 font-semibold text-sm mt-1">
                                        <span class="item-single-price">{{ number_format($details['price'], 2, '.', '') }}</span> AZN
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center justify-between sm:justify-end gap-6 w-full sm:w-auto border-t sm:border-t-0 pt-3 sm:pt-0 border-gray-50">
                                <div class="flex items-center border border-gray-200 rounded-xl bg-gray-50 p-1">
                                    <button class="w-8 h-8 rounded-lg flex items-center justify-center text-gray-500 hover:bg-white hover:text-orange-600 transition shadow-xs cursor-pointer update-cart" data-action="decrease">
                                        <i class="fa-solid fa-minus text-xs"></i>
                                    </button>
                                    <span class="px-4 font-bold text-gray-900 text-sm quantity-value">{{ $details['quantity'] }}</span>
                                    <button class="w-8 h-8 rounded-lg flex items-center justify-center text-gray-500 hover:bg-white hover:text-orange-600 transition shadow-xs cursor-pointer update-cart" data-action="increase">
                                        <i class="fa-solid fa-plus text-xs"></i>
                                    </button>
                                </div>

                                <div class="flex items-center gap-4">
                                    <div class="text-right hidden sm:block">
                                        <p class="text-xs text-gray-400">Cəmi</p>
                                        <p class="font-black text-gray-950">
                                            <span class="item-total-val">{{ number_format($details['price'] * $details['quantity'], 2, '.', '') }}</span> AZN
                                        </p>
                                    </div>
                                    <button class="w-10 h-10 rounded-xl bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition flex items-center justify-center shadow-xs cursor-pointer remove-from-cart" title="Sil">
                                        <i class="fa-solid fa-trash-can text-sm"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Sağ tərəf: Hesabat və Sifariş Formu --}}
                <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm sticky top-24" id="cart-summary-card">
                    <h2 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-4 mb-4">Sifariş təfərrüatı</h2>
                    
                    <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form">
                        @csrf
                        
                        <div class="space-y-4 mb-6">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Adınız və Soyadınız *</label>
                                {{-- 🌟 DÜZƏLİŞ: Əgər daxil olan istifadəçinin adı Admin-dirsə xananı boş saxlayır ki, müştəri öz adını yazsın --}}
                                <input type="text" name="customer_name" required autocomplete="off" value="{{ old('customer_name', (auth()->check() && !str_contains(strtolower(auth()->user()->name), 'admin')) ? auth()->user()->name : '') }}" placeholder="Adınızı daxil edin" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-orange-500 font-medium">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Telefon Nömrəniz *</label>
                                <input type="text" name="customer_phone" required autocomplete="off" value="{{ old('customer_phone') }}" placeholder="+994" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-orange-500 font-medium">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Sifariş Növü *</label>
                                <select name="delivery_type" id="delivery_type" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-orange-500 font-medium cursor-pointer">
                                    <option value="table" {{ session('table_id') ? 'selected' : '' }}>Masaya Xidmət</option>
                                    <option value="delivery" {{ !session('table_id') ? 'selected' : '' }}>Ünvana Çatdırılma</option>
                                </select>
                            </div>

                            <div id="delivery_details_wrapper" class="{{ session('table_id') ? 'block' : 'hidden' }}">
                                <label id="delivery_details_label" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Masa Nömrəsi *</label>
                                {{-- 🌟 DÜZƏLİŞ: QR Kod oxunubsa sessiyadakı ID-yə əsasən bazadan real masa nömrəsini tapıb bura yazır --}}
                                <textarea name="delivery_details" id="delivery_details" rows="2" autocomplete="off" placeholder="Masa nömrəsini daxil edin..." class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-orange-500 font-medium resize-none">{{ old('delivery_details', session('table_id') ? (\App\Models\Table::find(session('table_id'))?->table_number ?? session('table_id')) : '') }}</textarea>
                            </div>
                        </div>

                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between text-gray-500">
                                <span>Məhsullar</span>
                                <span id="summary-subtotal">{{ number_format($total, 2, '.', '') }} AZN</span>
                            </div>
                            <div class="flex justify-between text-gray-500">
                                <span>Çatdırılma</span>
                                <span class="text-green-600 font-medium" id="delivery-text">{{ session('table_id') ? 'Pulsuz (Masaya)' : 'Pulsuz' }}</span>
                            </div>
                            
                            <hr class="border-gray-100 my-2">
                            
                            <div class="flex justify-between items-baseline pt-2">
                                <span class="text-base font-bold text-gray-900">Yekun məbləğ</span>
                                <span class="text-2xl font-black text-orange-600" id="summary-total">{{ number_format($total, 2, '.', '') }} AZN</span>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-orange-600 hover:bg-orange-700 text-white font-bold py-4 px-4 rounded-2xl transition shadow-lg shadow-orange-600/20 mt-6 flex items-center justify-center gap-2 cursor-pointer text-base border-0">
                            Sifarişi rəsmiləşdir <i class="fa-solid fa-arrow-right text-sm"></i>
                        </button>
                    </form>
                    
                    <div class="mt-4 flex items-center justify-center gap-2 text-xs text-gray-400">
                        <i class="fa-solid fa-shield-halved text-green-500"></i> Sifarişiniz anında mətbəxə ötürülür.
                    </div>
                </div>

            </div>
        @else
            <div id="empty-cart-template">
                <div class="max-w-md mx-auto text-center py-16 bg-white rounded-3xl border border-gray-100 shadow-xs px-6">
                    <div class="w-24 h-24 bg-orange-50 rounded-full flex items-center justify-center text-orange-500 text-4xl mx-auto mb-6 shadow-inner">
                        <i class="fa-solid fa-basket-shopping"></i>
                    </div>
                    <h2 class="text-2xl font-extrabold text-gray-900">Səbətiniz boşdur</h2>
                    <p class="text-gray-400 text-sm mt-2 max-w-xs mx-auto">Görünür hələ menyudan heç bir ləzzətli yemək seçməmisiniz.</p>
                    
                    <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 bg-gray-900 hover:bg-orange-600 text-white font-bold py-3 px-6 rounded-xl transition shadow-md mt-8 text-sm decoration-none">
                        Menyuya göz gəzdir <i class="fa-solid fa-utensils"></i>
                    </a>
                </div>
            </div>
        @endif
    </div>

    <script>
        const deliveryTypeSelect = document.getElementById('delivery_type');
        const deliveryText = document.getElementById('delivery-text');
        const deliveryWrapper = document.getElementById('delivery_details_wrapper');
        const deliveryLabel = document.getElementById('delivery_details_label');
        const deliveryInput = document.getElementById('delivery_details');

        function handleDeliveryTypeChange(value, isFirstLoad = false) {
            if(!deliveryTypeSelect) return;
            
            // Yalnız istifadəçi özü əllə selecti dəyişərsə xananı sıfırla, ilk yüklənmədə (QR nömrəsi gəlirsə) toxunma
            if(!isFirstLoad && deliveryInput) {
                deliveryInput.value = '';
            }
            
            if(value === 'delivery') {
                if(deliveryText) deliveryText.innerText = "Pulsuz";
                if(deliveryLabel) deliveryLabel.innerText = "Çatdırılma Ünvanı *";
                if(deliveryInput) deliveryInput.placeholder = "Tam ünvanınızı qeyd edin (Məhəllə, ev, mənzil)...";
                if(deliveryWrapper) deliveryWrapper.classList.remove('hidden');
                if(deliveryInput) deliveryInput.required = true;
            } else {
                if(deliveryText) deliveryText.innerText = "Pulsuz (Masaya)";
                if(deliveryLabel) deliveryLabel.innerText = "Masa Nömrəsi *";
                if(deliveryInput) deliveryInput.placeholder = "Masa nömrəsini daxil edin...";
                if(deliveryWrapper) deliveryWrapper.classList.remove('hidden');
                if(deliveryInput) deliveryInput.required = true;
            }
        }

        if(deliveryTypeSelect) {
            // Səhifə yüklənəndə mövcud dəyəri qoru (Sessiya masa nömrəsi bura düşsün)
            handleDeliveryTypeChange(deliveryTypeSelect.value, true);

            deliveryTypeSelect.addEventListener('change', function() {
                handleDeliveryTypeChange(this.value, false);
            });
        }

        function formatMoney(amount) {
            return parseFloat(amount).toFixed(2);
        }

        function animateRowRemoval(row, callback) {
            row.style.opacity = '0';
            row.style.transform = 'scale(0.95)';
            row.style.transition = 'all 0.25s ease';
            setTimeout(() => {
                row.remove();
                if(callback) callback();
            }, 250);
        }

        function renderEmptyCartUI() {
            const container = document.getElementById('cart-container');
            container.innerHTML = `
                <h1 class="text-3xl font-black text-gray-950 tracking-tight mb-8 flex items-center gap-3">
                    <i class="fa-solid fa-basket-shopping text-orange-600"></i> Səbətim
                </h1>
                <div class="max-w-md mx-auto text-center py-16 bg-white rounded-3xl border border-gray-100 shadow-xs px-6">
                    <div class="w-24 h-24 bg-orange-50 rounded-full flex items-center justify-center text-orange-500 text-4xl mx-auto mb-6 shadow-inner">
                        <i class="fa-solid fa-basket-shopping"></i>
                    </div>
                    <h2 class="text-2xl font-extrabold text-gray-900">Səbətiniz boşdur</h2>
                    <p class="text-gray-400 text-sm mt-2 max-w-xs mx-auto">Görünür hələ menyudan heç bir ləzzətli yemək seçməmisiniz.</p>
                    <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 bg-gray-900 hover:bg-orange-600 text-white font-bold py-3 px-6 rounded-xl transition shadow-md mt-8 text-sm decoration-none">
                        Menyuya göz gəzdir <i class="fa-solid fa-utensils"></i>
                    </a>
                </div>
            `;
        }

        function updateSummaryCard() {
            let grandTotal = 0;
            const items = document.querySelectorAll('.cart-item-row');
            
            items.forEach(row => {
                const price = parseFloat(row.getAttribute('data-price'));
                const quantityVal = row.querySelector('.quantity-value');
                if (quantityVal) {
                    const qty = parseInt(quantityVal.innerText);
                    grandTotal += price * qty;
                }
            });

            const subtotalEl = document.getElementById('summary-subtotal');
            const totalEl = document.getElementById('summary-total');

            if(subtotalEl && totalEl) {
                subtotalEl.innerText = formatMoney(grandTotal) + " AZN";
                totalEl.innerText = formatMoney(grandTotal) + " AZN";
            }

            if(items.length === 0) {
                renderEmptyCartUI();
            }
        }

        document.querySelectorAll('.update-cart').forEach(button => {
            button.addEventListener('click', function() {
                const row = this.closest('.cart-item-row');
                const id = row.getAttribute('data-id');
                const price = parseFloat(row.getAttribute('data-price'));
                const action = this.getAttribute('data-action');
                let quantityElement = row.querySelector('.quantity-value');
                let currentQty = parseInt(quantityElement.innerText);

                let targetQty = action === 'increase' ? currentQty + 1 : currentQty - 1;

                if (targetQty < 1) {
                    executeRemoveItem(row, id);
                    return;
                }

                fetch('{{ route('cart.update') }}', {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ 
                        id: id, 
                        quantity: targetQty 
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if(data.success) {
                        quantityElement.innerText = targetQty;
                        let itemTotalElement = row.querySelector('.item-total-val');
                        if(itemTotalElement) {
                            itemTotalElement.innerText = formatMoney(price * targetQty);
                        }
                        updateSummaryCard();
                    }
                })
                .catch(err => console.error("Xəta:", err));
            });
        });

        function executeRemoveItem(row, id) {
            fetch('{{ route('cart.remove') }}', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ id: id })
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    animateRowRemoval(row, function() {
                        updateSummaryCard();
                    });
                }
            })
            .catch(err => console.error("Xəta:", err));
        }

        document.querySelectorAll('.remove-from-cart').forEach(button => {
            button.addEventListener('click', function() {
                if(confirm('Bu məhsulu səbətdən silmək istədiyinizə əminsiniz?')) {
                    const row = this.closest('.cart-item-row');
                    const id = row.getAttribute('data-id');
                    executeRemoveItem(row, id);
                }
            });
        });
    </script>
</body>
</html>