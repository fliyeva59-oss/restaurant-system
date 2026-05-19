<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sifarişlərin İdarə Edilməsi - Admin Panel</title>
    <!-- Tailwind CSS v4 və FontAwesome İkonları -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .transition-all-custom { transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1); }
    </style>
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-800">

    @php
        // Controller-dən hansı adla gəlibsə, onu vahid $ordersList dəyişəninə mənimsədirik (Xətanın qarşısını almaq üçün)
        $ordersList = $orders ?? $recentOrders ?? collect();
    @endphp

    <div class="flex min-h-screen">
        
        {{-- 1. SOL MENYU (SIDEBAR) --}}
        <aside class="w-68 bg-slate-900 text-slate-200 hidden md:flex flex-col justify-between p-5 shrink-0 border-r border-slate-800 shadow-xl">
            <div class="space-y-7">
                <!-- Logo Sahəsi -->
                <div class="text-xl font-black text-white px-3 py-2 flex items-center gap-3 tracking-wide border-b border-slate-800/60 pb-5">
                    <div class="w-9 h-9 bg-orange-500 rounded-xl flex items-center justify-center text-white shadow-lg shadow-orange-500/20">
                        <i class="fa-solid fa-utensils text-sm"></i>
                    </div>
                    <span>Restoran<span class="text-orange-500">Pro</span></span>
                </div>
                
                <!-- Naviqasiya -->
                <nav class="space-y-1.5 text-sm font-semibold">
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-widest px-3 block mb-2">Əsas Menyu</span>
                    
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3.5 px-3.5 py-3 text-slate-400 hover:bg-slate-800/60 hover:text-white rounded-xl transition-all-custom decoration-none group">
                        <i class="fa-solid fa-chart-pie text-lg text-slate-500 group-hover:text-orange-500 transition-colors"></i> 
                        <span>Dashboard</span>
                    </a>
                    
                    <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3.5 px-3.5 py-3 bg-gradient-to-r from-orange-500 to-amber-500 text-white rounded-xl shadow-md shadow-orange-500/10 transition-all-custom decoration-none">
                        <i class="fa-solid fa-receipt text-lg"></i> 
                        <span>Bütün Sifarişlər</span>
                    </a>
                    
                    <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3.5 px-3.5 py-3 text-slate-400 hover:bg-slate-800/60 hover:text-white rounded-xl transition-all-custom decoration-none group">
                        <i class="fa-solid fa-layer-group text-lg text-slate-500 group-hover:text-orange-500 transition-colors"></i> 
                        <span>Kateqoriyalar</span>
                    </a>
                    
                    <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3.5 px-3.5 py-3 text-slate-400 hover:bg-slate-800/60 hover:text-white rounded-xl transition-all-custom decoration-none group">
                        <i class="fa-solid fa-bowl-food text-lg text-slate-500 group-hover:text-orange-500 transition-colors"></i> 
                        <span>Məhsullar</span>
                    </a>
                </nav>
            </div>
            
            <div class="border-t border-slate-800/60 pt-4 text-xs text-slate-500 px-3 flex items-center justify-between">
                <span>İdarəetmə Paneli</span>
                <span class="bg-slate-800 px-2 py-0.5 rounded text-[10px] text-slate-400 font-mono">v1.2</span>
            </div>
        </aside>

        {{-- 2. ƏSAS MƏZMUN SAHƏSİ --}}
        <main class="flex-1 p-6 md:p-10 max-w-7xl mx-auto w-full space-y-8">
            
            {{-- Üst Başlıq Hissəsi --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-200 pb-6">
                <div>
                    <div class="text-xs font-bold text-orange-500 uppercase tracking-widest mb-1">Sifariş jurnalı</div>
                    <h1 class="text-3xl font-black text-slate-900 tracking-tight flex items-center gap-2.5">
                        <i class="fa-solid fa-folder-open text-slate-400 text-2xl"></i> Sifarişlərin Siyahısı
                    </h1>
                </div>
                
                <!-- Aktiv Qeyd İndikatoru -->
                <div class="flex items-center gap-2 bg-white px-4 py-2 rounded-2xl border border-slate-200/80 shadow-xs">
                    <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                    <span class="text-xs font-bold text-slate-600">Sistem aktivdir: {{ count($ordersList) }} qeyd</span>
                </div>
            </div>

            {{-- Uğur Mesajı Bildirişi --}}
            @if(session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl flex items-center gap-3 text-sm font-semibold shadow-xs">
                    <div class="w-7 h-7 bg-emerald-500 rounded-lg flex items-center justify-center text-white shadow-xs">
                        <i class="fa-solid fa-check text-xs"></i>
                    </div>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            {{-- SİFARİŞ CƏDVƏLİ --}}
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-list-check text-orange-500"></i> Son Gələn Sifarişlər
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-slate-50/70 border-b border-slate-100 text-slate-400 font-bold text-xs uppercase tracking-wider">
                                <th class="p-4.5 pl-6">ID</th>
                                <th class="p-4.5">Masa</th>
                                <th class="p-4.5">Sifariş Tərkibi</th>
                                <th class="p-4.5">Ümumi Məbləğ</th>
                                <th class="p-4.5">Cari Status</th>
                                <th class="p-4.5 text-right pr-6">Statusu Dəyiş</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                            @forelse($ordersList as $order)
                                <tr class="hover:bg-slate-50/40 transition-colors group">
                                    <!-- Sifariş ID -->
                                    <td class="p-4.5 pl-6 font-bold text-slate-900 font-mono text-xs">
                                        <span class="text-slate-400">#</span>{{ $order->id }}
                                    </td>
                                    
                                    <!-- Masa Nömrəsi -->
                                    <td class="p-4.5">
                                        <span class="bg-orange-50 text-orange-700 px-3 py-1.5 rounded-xl text-xs font-black border border-orange-100/60 shadow-2xs">
                                            <i class="fa-solid fa-chair text-[10px] mr-1"></i> Masa {{ $order->table->number ?? $order->table_id }}
                                        </span>
                                    </td>
                                    
                                    <!-- Məhsullar və Sayları -->
                                    <td class="p-4.5 max-w-xs md:max-w-sm">
                                        <div class="flex flex-wrap gap-1.5">
                                            @foreach($order->items as $item)
                                                <span class="bg-slate-100 text-slate-700 px-2 py-1 rounded-lg text-xs font-semibold border border-slate-200/50 inline-flex items-center gap-1">
                                                    <span class="text-slate-900 font-bold">{{ $item->product->name ?? 'Məhsul' }}</span>
                                                    <span class="text-[10px] bg-slate-200 px-1 py-0.2 rounded-md font-mono text-slate-600">{{ $item->quantity }}x</span>
                                                </span>
                                            @endforeach
                                        </div>
                                    </td>
                                    
                                    <!-- Məbləğ -->
                                    <td class="p-4.5 font-black text-slate-900 text-base">
                                        {{ number_format($order->total_price, 2) }} <span class="text-xs font-bold text-slate-400">AZN</span>
                                    </td>
                                    
                                    <!-- Statuslar -->
                                    <td class="p-4.5">
                                        @if($order->status == 'pending')
                                            <span class="inline-flex items-center gap-1.5 text-xs bg-amber-50 text-amber-700 px-2.5 py-1 rounded-full font-bold border border-amber-200/50">
                                                <span class="w-1.5 h-1.5 bg-amber-500 rounded-full"></span> Gözləyir
                                            </span>
                                        @elseif($order->status == 'accepted')
                                            <span class="inline-flex items-center gap-1.5 text-xs bg-blue-50 text-blue-700 px-2.5 py-1 rounded-full font-bold border border-blue-200/50">
                                                <span class="w-1.5 h-1.5 bg-blue-500 rounded-full animate-pulse"></span> Hazırlanır
                                            </span>
                                        @elseif($order->status == 'completed')
                                            <span class="inline-flex items-center gap-1.5 text-xs bg-emerald-50 text-emerald-700 px-2.5 py-1 rounded-full font-bold border border-emerald-200/50">
                                                <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span> Tamamlandı
                                            </span>
                                        @elseif($order->status == 'cancelled')
                                            <span class="inline-flex items-center gap-1.5 text-xs bg-rose-50 text-rose-700 px-2.5 py-1 rounded-full font-bold border border-rose-200/50">
                                                <span class="w-1.5 h-1.5 bg-rose-500 rounded-full"></span> Ləğv edildi
                                            </span>
                                        @endif
                                    </td>
                                    
                                    <!-- Status Dəyişmə Select Paneli -->
                                    <td class="p-4.5 text-right pr-6">
                                        <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="inline-block m-0">
                                            @csrf
                                            @method('PATCH')
                                            <div class="relative inline-block">
                                                <select name="status" onchange="this.form.submit()" 
                                                        class="text-xs bg-white border border-slate-200 hover:border-slate-300 text-slate-700 font-bold py-1.5 pl-3 pr-8 rounded-xl shadow-2xs focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 cursor-pointer appearance-none min-w-[120px] transition-all-custom">
                                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Gözləyir</option>
                                                    <option value="accepted" {{ $order->status == 'accepted' ? 'selected' : '' }}>Qəbul et</option>
                                                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Tamamla</option>
                                                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Ləğv et</option>
                                                </select>
                                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2.5 text-slate-400 border-l border-slate-100 my-1">
                                                    <i class="fa-solid fa-chevron-down text-[10px]"></i>
                                                </div>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-12 text-center text-slate-400 font-medium">
                                        <div class="flex flex-col items-center justify-center gap-3">
                                            <div class="w-12 h-12 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center text-xl">
                                                <i class="fa-solid fa-inbox"></i>
                                            </div>
                                            <span>Sistemdə hələ ki, heç bir aktiv sifariş tapılmadı.</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

</body>
</html>