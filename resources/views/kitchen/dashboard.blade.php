<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mətbəx Paneli - GustoPlatform</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-900 font-sans antialiased text-gray-100 min-h-screen">

    <header class="bg-gray-800 border-b border-gray-700 sticky top-0 z-50 shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-xl font-black text-orange-500 flex items-center gap-2">
                <i class="fa-solid fa-fire-burner animate-pulse"></i> GUSTO MƏTBƏX PANELİ
            </h1>
            <div class="flex items-center gap-4 text-sm">
                <span class="bg-gray-700 px-3 py-1.5 rounded-lg border border-gray-600 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-green-500 animate-ping"></span> Canlı rejim aktivdir
                </span>
                <span id="pending-badge" class="bg-red-500 text-white font-bold px-3 py-1.5 rounded-lg">Gözləyən: 0</span>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 py-8">
        <div id="kitchen-orders-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="col-span-full text-center py-20 text-gray-500">
                <i class="fa-solid fa-spinner fa-spin text-3xl mb-4 text-orange-500"></i>
                <p>Sifarişlər yüklənir...</p>
            </div>
        </div>
    </main>

    <!-- 🔔 Səs Faylları (public/sound/notification.mp3 qovluğundan oxunur) -->
    <audio id="notification-sound" src="/sound/notification.mp3" preload="auto"></audio>
    <audio id="admin-alert-sound" src="/sound/notification.mp3" preload="auto"></audio>

    <!-- Dinamik Toast Bildiriş Konteyneri -->
    <div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-3"></div>

    <script>
        let previousOrderIds = [];
        let notifiedOrderIds = [];

        // 1. MƏTBƏX SİFARİŞLƏRİNİ GETİRMƏK
        function fetchKitchenData() {
            fetch('/kitchen/data')
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        renderOrders(data.orders);
                    }
                })
                .catch(err => console.error("Məlumat oxunarkən xəta:", err));
        }

        // 2. SİFARİŞLƏRİ EKRANA ÇIXARTMAQ
        function renderOrders(orders) {
            const grid = document.getElementById('kitchen-orders-grid');
            const badge = document.getElementById('pending-badge');
            
            let pendingCount = orders.filter(o => o.status === 'pending').length;
            badge.innerText = `Gözləyən: ${pendingCount}`;

            let currentOrderIds = orders.map(o => o.id);
            let hasNewOrder = currentOrderIds.some(id => !previousOrderIds.includes(id));
            
            if (hasNewOrder && previousOrderIds.length > 0) {
                // Yeni sifariş gələndə lokal səsi təhlükəsiz ifa etmək
                const newOrderSound = document.getElementById('notification-sound');
                if (newOrderSound) {
                    newOrderSound.currentTime = 0;
                    newOrderSound.volume = 1.0;
                    newOrderSound.play().catch(e => console.log("Səs bloklandı:", e));
                }
            }
            previousOrderIds = currentOrderIds;

            if (orders.length === 0) {
                grid.innerHTML = `
                    <div class="col-span-full text-center py-20 bg-gray-800 rounded-2xl border border-gray-700 border-dashed">
                        <i class="fa-solid fa-circle-check text-green-500 text-4xl mb-3"></i>
                        <h3 class="text-lg font-bold">Bütün sifarişlər hazırdır!</h3>
                        <p class="text-sm text-gray-500 mt-1">Yeni sifariş daxil olduqda burada görünəcək.</p>
                    </div>
                `;
                return;
            }

            let html = '';
            orders.forEach(order => {
                let statusBg = '';
                let statusText = '';
                let actionButton = '';

                if (order.status === 'pending') {
                    statusBg = 'bg-red-500/20 text-red-400 border-red-500/30';
                    statusText = 'Gözləmədə';
                    actionButton = `<button onclick="changeStatus(${order.id}, 'accepted')" class="w-full bg-amber-600 hover:bg-amber-500 text-white font-bold py-2.5 px-4 rounded-xl transition flex items-center justify-center gap-2 cursor-pointer text-sm font-sans border-0 shadow-sm active:scale-95">
                        <i class="fa-solid fa-fire"></i> Sifarişi Qəbul Et
                    </button>`;
                } else if (order.status === 'accepted') {
                    statusBg = 'bg-amber-500/20 text-amber-400 border-amber-500/30';
                    statusText = 'Qəbul Edildi';
                    actionButton = `<button onclick="changeStatus(${order.id}, 'preparing')" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-2.5 px-4 rounded-xl transition flex items-center justify-center gap-2 cursor-pointer text-sm font-sans border-0 shadow-sm active:scale-95">
                        <i class="fa-solid fa-kitchen-set"></i> Hazırlamağa Başla
                    </button>`;
                } else if (order.status === 'preparing') {
                    statusBg = 'bg-blue-500/20 text-blue-400 border-blue-500/30';
                    statusText = 'Hazırlanır';
                    actionButton = `<button onclick="changeStatus(${order.id}, 'completed')" class="w-full bg-green-600 hover:bg-green-500 text-white font-bold py-2.5 px-4 rounded-xl transition flex items-center justify-center gap-2 cursor-pointer text-sm font-sans border-0 shadow-sm active:scale-95">
                        <i class="fa-solid fa-check"></i> Hazırdır, Çıxart
                    </button>`;
                }

                let itemsHtml = '';
                if (order.items && order.items.length > 0) {
                    order.items.forEach(item => {
                        itemsHtml += `
                            <div class="flex justify-between items-center border-b border-gray-700/50 py-2.5 last:border-0">
                                <div>
                                    <p class="font-bold text-gray-200 text-base">${item.product ? item.product.name : 'Məhsul Mövcud Deyil'}</p>
                                </div>
                                <span class="bg-gray-700 text-orange-400 font-black px-3 py-1 rounded-lg text-sm border border-gray-600">x${item.quantity}</span>
                            </div>
                        `;
                    });
                } else {
                    itemsHtml = `<p class="text-xs text-gray-500 text-center py-2">Sifariş daxilində məhsul tapılmadı.</p>`;
                }

                let tableDisplay = 'Onlayn';
                if (order.table) {
                    tableDisplay = order.table.number ? 'Masa ' + order.table.number : 'Masa ' + order.table.id;
                }

                let deliveryInfo = order.delivery_type === 'table' 
                    ? `<span class="bg-blue-500/20 text-blue-400 border border-blue-500/30 px-2 py-0.5 rounded text-xs">${tableDisplay}</span>` 
                    : `<span class="bg-purple-500/20 text-purple-400 border border-purple-500/30 px-2 py-0.5 rounded text-xs">Çatdırılma</span>`;

                html += `
                    <div class="bg-gray-800 border border-gray-700 rounded-2xl p-5 shadow-md flex flex-col justify-between transition hover:border-gray-600" id="order-card-${order.id}">
                        <div>
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h3 class="font-black text-lg text-white">Sifariş #${order.id}</h3>
                                    <p class="text-xs text-gray-400 mt-0.5">${order.customer_name || 'Müştəri Adı Qeyd Edilməyib'}</p>
                                </div>
                                <div class="flex flex-col items-end gap-1.5">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold border ${statusBg}">${statusText}</span>
                                    ${deliveryInfo}
                                </div>
                            </div>

                            <div class="bg-gray-900/50 rounded-xl p-3 border border-gray-700/40 mb-5 max-h-60 overflow-y-auto">
                                ${itemsHtml}
                            </div>
                            
                            ${order.delivery_details ? `<p class="text-xs text-gray-400 bg-gray-900/30 p-2 rounded-lg border border-gray-700/50 mb-4"><b class="text-gray-300">Qeyd:</b> ${order.delivery_details}</p>` : ''}
                        </div>

                        <div class="flex gap-2">
                            <button onclick="changeStatus(${order.id}, 'cancelled')" class="bg-red-500/10 hover:bg-red-500 text-red-400 hover:text-white border border-red-500/20 p-2.5 rounded-xl transition cursor-pointer active:scale-95" title="Ləğv et">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                            ${actionButton}
                        </div>
                    </div>
                `;
            });

            grid.innerHTML = html;
        }

        // 3. STATUSU DƏYİŞMƏK
        function changeStatus(id, status) {
            fetch(`/kitchen/order/${id}/update-status/${status}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(res => res.json())
            .then(data => { 
                if(data.success) {
                    fetchKitchenData();
                } else {
                    alert('Xəta: ' + data.message);
                }
            })
            .catch(err => console.error("Status yenilənərkən xəta baş verdi:", err));
        }

        // 4. ADMİN ÜÇÜN HAZIR SİFARİŞ BİLDİRİŞLƏRİNİ YOXLAMAQ
        function checkKitchenNotifications() {
            fetch('/admin/check-completed')
                .then(res => res.json())
                .then(data => {
                    if (data.success && data.orders.length > 0) {
                        data.orders.forEach(order => {
                            if (!notifiedOrderIds.includes(order.id)) {
                                notifiedOrderIds.push(order.id);
                                showToast(order); 
                            }
                        });
                    }
                })
                .catch(err => console.error("Mətbəx bildirişləri oxunarkən xəta:", err));
        }

        // 5. TOAST PƏNCƏRƏSİ VƏ LOKAL SƏS SİSTEMİ
        function showToast(order) {
            const container = document.getElementById('toast-container');
            let tableText = order.table ? `Masa ${order.table.number || order.table.id}` : 'Çatdırılma / Onlayn';
            
            const toast = document.createElement('div');
            toast.className = "bg-gray-800 border-l-4 border-green-500 text-white p-4 rounded-xl shadow-2xl flex items-center gap-4 min-w-[300px] transform translate-y-5 opacity-0 transition-all duration-300";
            
            toast.innerHTML = `
                <div class="bg-green-500/20 p-2 rounded-lg text-green-400">
                    <i class="fa-solid fa-bell-concierge text-xl animate-bounce"></i>
                </div>
                <div class="flex-1">
                    <h4 class="font-black text-sm text-green-400">SİFARİŞ HAZIRDIR!</h4>
                    <p class="text-xs text-gray-300 font-bold mt-0.5">Sifariş #${order.id} — ${tableText}</p>
                </div>
                <button onclick="this.parentElement.remove()" class="text-gray-500 hover:text-white cursor-pointer text-sm">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            `;

            container.appendChild(toast);

            // 🔥 Səsi public/sound/ qovluğundan maksimum güclə tetiklemek
            const alertSound = document.getElementById('admin-alert-sound');
            if (alertSound) {
                alertSound.currentTime = 0; 
                alertSound.volume = 1.0;    
                alertSound.play().catch(error => {
                    console.log("Autoplay maneəsi: Zəhmət olmasa səhifəyə bir dəfə klikləyin. Detal:", error);
                });
            }

            // Animasiya ilə görünmə
            setTimeout(() => {
                toast.classList.remove('translate-y-5', 'opacity-0');
            }, 10);

            // 7 saniyə sonra avtomatik bağlanma
            setTimeout(() => {
                toast.classList.add('opacity-0', 'translate-y-2');
                setTimeout(() => toast.remove(), 300);
            }, 7000);
        }

        // İntervalların idarə olunması (Hər 5 saniyədən bir)
        fetchKitchenData();
        setInterval(fetchKitchenData, 5000);
        setInterval(checkKitchenNotifications, 5000);
    </script>
</body>
</html>