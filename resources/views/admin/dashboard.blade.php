<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Ümumi İdarəetmə Paneli</title>
    <!-- Tailwind CSS və FontAwesome -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-800">

    <div class="flex min-h-screen">
        
        {{-- 1. SOL MENYU (SIDEBAR) --}}
        <aside class="w-64 bg-gray-900 text-gray-200 hidden md:flex flex-col justify-between p-4 shrink-0">
            <div class="space-y-6">
                <div class="text-xl font-black text-orange-500 px-3 flex items-center gap-2">
                    <i class="fa-solid fa-utensils"></i> Restoran Paneli
                </div>
                <nav class="space-y-1 text-sm font-semibold">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 bg-gray-800 text-white rounded-xl transition decoration-none">
                        <i class="fa-solid fa-house text-orange-500"></i> Ana Səhifə (Dashboard)
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 px-3 py-2.5 text-gray-400 hover:bg-gray-800 hover:text-white rounded-xl transition decoration-none">
                        <i class="fa-solid fa-receipt"></i> Bütün Sifarişlər
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-3 py-2.5 text-gray-400 hover:bg-gray-800 hover:text-white rounded-xl transition decoration-none">
                        <i class="fa-solid fa-tags"></i> Kateqoriyalar
                    </a>
                    <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 px-3 py-2.5 text-gray-400 hover:bg-gray-800 hover:text-white rounded-xl transition decoration-none">
                        <i class="fa-solid fa-burger"></i> Məhsullar
                    </a>
                    <a href="{{ route('kitchen.dashboard') }}" target="_blank" class="flex items-center gap-3 px-3 py-2.5 text-gray-400 hover:bg-gray-800 hover:text-white rounded-xl transition decoration-none border-t border-gray-800 mt-4 pt-4">
                        <i class="fa-solid fa-fire-burner"></i> Mətbəx Ekranı <i class="fa-solid fa-arrow-up-right-from-square text-xs opacity-50"></i>
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="pt-4">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 text-red-400 hover:bg-red-500/10 hover:text-red-500 rounded-xl transition border-0 bg-transparent text-left font-semibold cursor-pointer text-sm">
                            <i class="fa-solid fa-right-from-bracket"></i> Çıxış Et
                        </button>
                    </form>
                </nav>
            </div>
            <div class="border-t border-gray-800 pt-4 text-xs text-gray-500 px-3">
                Sistem v1.2
            </div>
        </aside>

        {{-- 2. ƏSAS MƏZMUN SAHƏSİ --}}
        <main class="flex-1 p-6 md:p-10 max-w-7xl mx-auto w-full space-y-8">
            
            {{-- Başlıq hissəsi --}}
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 border-b border-gray-100 pb-6">
                <div>
                    <h1 class="text-3xl font-black text-gray-950 tracking-tight">Xoş Gəldiniz, Admin!</h1>
                    <p class="text-sm text-gray-500 font-medium mt-1">Restoranınızın anlıq vəziyyəti, sifarişlər və rezervasiyalar.</p>
                </div>
            </div>

            @if(session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl flex items-center gap-3 text-sm font-semibold shadow-xs">
                    <i class="fa-solid fa-circle-check text-base"></i> {{ session('success') }}
                </div>
            @endif

            {{-- 3. STATİSTİKA KARTLARI --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <!-- Ümumi Gəlir -->
                <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs flex items-center justify-between">
                    <div class="space-y-1">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">Kassa (Ümumi)</span>
                        <div class="text-2xl font-black text-gray-900">{{ number_format($totalEarnings, 2) }} AZN</div>
                    </div>
                    <div class="w-12 h-12 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 text-xl"><i class="fa-solid fa-wallet"></i></div>
                </div>
                <!-- Bugünkü Gəlir -->
                <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs flex items-center justify-between">
                    <div class="space-y-1">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">Bugünkü Gəlir</span>
                        <div class="text-2xl font-black text-orange-600">{{ number_format($todayEarnings, 2) }} AZN</div>
                    </div>
                    <div class="w-12 h-12 bg-orange-50 rounded-2xl flex items-center justify-center text-orange-600 text-xl"><i class="fa-solid fa-calendar-day"></i></div>
                </div>
                <!-- Gözləyən Sifarişlər -->
                <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs flex items-center justify-between">
                    <div class="space-y-1">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">Yeni Sifarişlər</span>
                        <div class="text-2xl font-black text-amber-600">{{ $pendingOrdersCount }}</div>
                    </div>
                    <div class="w-12 h-12 bg-amber-50 rounded-2xl flex items-center justify-center text-amber-600 text-xl relative">
                        <i class="fa-solid fa-bell"></i>
                        @if($pendingOrdersCount > 0)
                            <span class="absolute top-2 right-2 w-2.5 h-2.5 bg-red-500 rounded-full animate-ping"></span>
                        @endif
                    </div>
                </div>
                <!-- Aktiv Masalar -->
                <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs flex items-center justify-between">
                    <div class="space-y-1">
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">Dolu Masalar</span>
                        <div class="text-2xl font-black text-blue-600">{{ $occupiedTablesCount }} / {{ $tablesCount }}</div>
                    </div>
                    <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 text-xl"><i class="fa-solid fa-chair"></i></div>
                </div>
            </div>


            {{-- 4. REZERVASİYALAR BÖLMƏSİ (DÜZƏLDİLMİŞ STRUKTUR) --}}
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 bg-gray-50/50">
                    <div>
                        <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
                            <i class="fa-solid fa-calendar-check text-orange-500"></i> Anlıq Rezervasiya Sorğuları
                        </h3>
                        <p class="text-xs text-gray-500 mt-0.5">Müştərilərin sistemdən göndərdiyi son 5 masa rezervasiyası.</p>
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-gray-50/30 border-b border-gray-100 text-gray-400 font-bold text-xs uppercase tracking-wider">
                                <th class="p-4">Müştəri</th>
                                <th class="p-4">Masa Nömrəsi</th>
                                <th class="p-4">Tarix və Saat</th>
                                <th class="p-4">Qonaq Sayı</th>
                                <th class="p-4">Status</th>
                                <th class="p-4 text-right">Əməliyyat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 font-medium text-gray-700">
                            @forelse($recentReservations as $reservation)
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    <td class="p-4">
                                        <div class="font-bold text-gray-900">{{ $reservation->customer_name ?? 'Qonaq' }}</div>
                                        <div class="text-xs text-gray-400 font-mono mt-0.5">{{ $reservation->customer_phone ?? '-' }}</div>
                                    </td>
                                    
                                    <td class="p-4">
                                        @if($reservation->table)
                                            <span class="bg-orange-50 text-orange-700 px-2.5 py-1 rounded-md text-xs font-bold border border-orange-100">
                                                Masa {{ $reservation->table->number ?? $reservation->table->id }}
                                            </span>
                                        @elseif(isset($reservation->table_id) && $reservation->table_id)
                                            <span class="bg-orange-50 text-orange-700 px-2.5 py-1 rounded-md text-xs font-bold border border-orange-100">
                                                Masa {{ $reservation->table_id }}
                                            </span>
                                        @else
                                            <span class="bg-gray-100 text-gray-400 px-2 py-1 rounded-md text-xs font-bold">Təyin edilməyib</span>
                                        @endif
                                    </td>

                                    <td class="p-4 font-mono text-xs">
                                        <div class="text-gray-900 font-bold">{{ \Carbon\Carbon::parse($reservation->reservation_date)->format('d.m.Y') }}</div>
                                        <div class="text-gray-400 mt-0.5">{{ $reservation->reservation_time }}</div>
                                    </td>

                                    <td class="p-4 font-bold text-gray-900">
                                        {{ $reservation->guests_count ?? '0' }} nəfər
                                    </td>

                                    <td class="p-4">
                                        @if($reservation->status == 'pending')
                                            <span class="text-xs bg-amber-50 text-amber-600 px-2.5 py-1 rounded-full font-bold border border-amber-100">Gözləyir</span>
                                        @elseif($reservation->status == 'confirmed')
                                            <span class="text-xs bg-emerald-50 text-emerald-600 px-2.5 py-1 rounded-full font-bold border border-emerald-100">Təsdiqləndi</span>
                                        @elseif($reservation->status == 'cancelled')
                                            <span class="text-xs bg-red-50 text-red-600 px-2.5 py-1 rounded-full font-bold border border-red-100">Ləğv Edildi</span>
                                        @endif
                                    </td>
                                    
                                    {{-- ƏMƏLİYYATLAR (HƏMİNDƏN İŞLƏYƏN FORM STRUKTURU) --}}
                                    <td class="p-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            @if($reservation->status == 'pending')
                                                <!-- Təsdiq Formu -->
                                                <form action="{{ route('admin.reservations.status', [$reservation->id, 'confirmed']) }}" method="POST" class="inline-block m-0">
                                                    @csrf
                                                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold py-1.5 px-3 rounded-lg shadow-xs transition border-0 cursor-pointer">
                                                        Təsdiqlə
                                                    </button>
                                                </form>
                                                
                                                <!-- Ləğv Et Formu -->
                                                <form action="{{ route('admin.reservations.status', [$reservation->id, 'cancelled']) }}" method="POST" class="inline-block m-0">
                                                    @csrf
                                                    <button type="submit" class="bg-red-50 text-red-600 hover:bg-red-100 text-xs font-bold py-1.5 px-3 rounded-lg transition border-0 cursor-pointer">
                                                        Ləğv et
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-xs text-gray-400 italic font-normal px-2.5 py-1 bg-gray-100 rounded-md">
                                                    {{ $reservation->status == 'confirmed' ? 'Təsdiqlənib' : 'Ləğv edilib' }}
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-8 text-center text-gray-400 font-medium">Hələ ki heç bir rezervasiya sorğusu yoxdur.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>


            {{-- 5. ƏN SON 10 SİFARİŞİN SİYAHISI --}}
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-100">
                    <h3 class="text-base font-bold text-gray-900 flex items-center gap-2"><i class="fa-solid fa-clock-rotate-left text-blue-500"></i> Son Gələn Sifarişlər</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-100 text-gray-400 font-bold text-xs uppercase tracking-wider">
                                <th class="p-4">Sifariş ID</th>
                                <th class="p-4">Masa</th>
                                <th class="p-4">Məhsullar (Say)</th>
                                <th class="p-4">Məbləğ</th>
                                <th class="p-4">Status</th>
                                <th class="p-4 text-right">Dəyişdir</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 font-medium text-gray-700">
                            @forelse($recentOrders as $order)
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    <td class="p-4 font-bold text-gray-900">#{{ $order->id }}</td>
                                    <td class="p-4">
                                        <span class="bg-blue-50 text-blue-700 px-2.5 py-1 rounded-md text-xs font-bold">Masa {{ $order->table->number ?? $order->table_id }}</span>
                                    </td>
                                    <td class="p-4 text-xs max-w-xs truncate">
                                        @foreach($order->items as $item)
                                            <span class="bg-gray-100 px-1.5 py-0.5 rounded text-gray-600">{{ $item->product->name ?? 'Məhsul' }} ({{ $item->quantity }}x)</span>
                                        @endforeach
                                    </td>
                                    <td class="p-4 font-bold text-gray-900">{{ number_format($order->total_price, 2) }} AZN</td>
                                    <td class="p-4">
                                        @if($order->status == 'pending')
                                            <span class="text-xs bg-amber-50 text-amber-600 px-2.5 py-1 rounded-full font-bold">Gözləyir</span>
                                        @elseif($order->status == 'accepted')
                                            <span class="text-xs bg-blue-50 text-blue-600 px-2.5 py-1 rounded-full font-bold">Hazırlanır</span>
                                        @elseif($order->status == 'completed')
                                            <span class="text-xs bg-emerald-50 text-emerald-600 px-2.5 py-1 rounded-full font-bold">Tamamlandı</span>
                                        @elseif($order->status == 'cancelled')
                                            <span class="text-xs bg-red-50 text-red-600 px-2.5 py-1 rounded-full font-bold">Ləğv edildi</span>
                                        @endif
                                    </td>
                                    <td class="p-4 text-right">
                                        <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="inline-flex gap-1">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" onchange="this.form.submit()" class="text-xs bg-gray-50 border border-gray-200 rounded-lg p-1 font-bold focus:outline-none cursor-pointer">
                                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Gözləyir</option>
                                                <option value="accepted" {{ $order->status == 'accepted' ? 'selected' : '' }}>Qəbul et</option>
                                                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Tamamla</option>
                                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Ləğv et</option>
                                            </select>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-8 text-center text-gray-400">Heç bir aktiv sifariş tapılmadı.</td>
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