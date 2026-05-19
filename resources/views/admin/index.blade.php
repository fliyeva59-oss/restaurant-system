@extends('layouts.app') {{-- Sizin əsas layout-un adı fərqlidirsə dəyişin (məs: admin.layout) --}}

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
        <h1 class="text-2xl font-bold text-gray-800 tracking-wide">📋 Canlı Sifariş İzləmə Paneli</h1>
        
        <!-- Status Filtrləri -->
        <div class="flex flex-wrap gap-2 bg-gray-100 p-1.5 rounded-xl border">
            <a href="{{ route('admin.orders.index') }}" class="px-4 py-1.5 rounded-lg text-sm font-medium {{ !request('status') ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-600 hover:text-gray-900' }}">Hamısı</a>
            <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="px-4 py-1.5 rounded-lg text-sm font-medium {{ request('status') === 'pending' ? 'bg-amber-500 text-white shadow-sm' : 'text-gray-600 hover:text-amber-500' }}">⏳ Gözləyən</a>
            <a href="{{ route('admin.orders.index', ['status' => 'accepted']) }}" class="px-4 py-1.5 rounded-lg text-sm font-medium {{ request('status') === 'accepted' ? 'bg-blue-500 text-white shadow-sm' : 'text-gray-600 hover:text-blue-500' }}">👨‍🍳 Hazırlanır</a>
            <a href="{{ route('admin.orders.index', ['status' => 'completed']) }}" class="px-4 py-1.5 rounded-lg text-sm font-medium {{ request('status') === 'completed' ? 'bg-green-500 text-white shadow-sm' : 'text-gray-600 hover:text-green-500' }}">✅ Tamamlanan</a>
            <a href="{{ route('admin.orders.index', ['status' => 'cancelled']) }}" class="px-4 py-1.5 rounded-lg text-sm font-medium {{ request('status') === 'cancelled' ? 'bg-red-500 text-white shadow-sm' : 'text-gray-600 hover:text-red-500' }}">❌ Ləğv edilən</a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl relative shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Sifariş ID / Tarix</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Müştəri / Əlaqə</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Xidmət Növü</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Sifariş Məzmunu</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Məbləğ</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-500 uppercase">Əməliyyat (Ofisiant/Admin)</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200 text-sm">
                    @forelse($orders as $order)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <!-- ID və Zaman -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="font-bold text-gray-900">#{{ $order->id }}</span>
                                <div class="text-xs text-gray-400 mt-0.5">{{ $order->created_at->format('H:i - d.m.Y') }}</div>
                            </td>
                            
                            <!-- Müştəri Məlumatı -->
                            <td class="px-6 py-4">
                                <div class="font-semibold text-gray-800">{{ $order->customer_name }}</div>
                                <div class="text-xs text-gray-500">{{ $order->customer_phone }}</div>
                            </td>
                            
                            <!-- Çatdırılma / Masa -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($order->delivery_type === 'table')
                                    <span class="inline-flex items-center gap-1 bg-purple-50 text-purple-700 text-xs font-semibold px-2.5 py-1 rounded-md border border-purple-100">
                                        🪑 Masa: {{ $order->table ? $order->table->name : ($order->table_id ?? 'N/A') }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 bg-blue-50 text-blue-700 text-xs font-semibold px-2.5 py-1 rounded-md border border-blue-100">
                                        🚀 Çatdırılma
                                    </span>
                                    <div class="text-xs text-gray-400 mt-1 max-w-[150px] truncate" title="{{ $order->delivery_details }}">{{ $order->delivery_details }}</div>
                                @endif
                            </td>
                            
                            <!-- Məhsullar siyahısı -->
                            <td class="px-6 py-4">
                                <ul class="space-y-0.5 text-xs text-gray-600">
                                    @foreach($order->items as $item)
                                        <li>• <span class="font-medium text-gray-800">{{ $item->product->name ?? 'Məhsul Silinib' }}</span> x <span class="font-bold text-gray-900">{{ $item->quantity }}</span></li>
                                    @endforeach
                                </ul>
                            </td>
                            
                            <!-- Toplam Qiymət -->
                            <td class="px-6 py-4 whitespace-nowrap font-bold text-gray-900">
                                {{ number_format($order->total_price, 2) }} AZN
                                <div class="text-[10px] font-normal {{ $order->payment_status === 'paid' ? 'text-green-500' : 'text-amber-500' }}">
                                    ({{ $order->payment_status === 'paid' ? 'Ödənilib' : 'Masada Ödəniş' }})
                                </div>
                            </td>
                            
                            <!-- Mövcud Status Rəngi -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($order->status === 'pending')
                                    <span class="bg-amber-100 text-amber-800 text-xs font-medium px-2 py-1 rounded-md">⏳ Gözləyir</span>
                                @elseif($order->status === 'accepted')
                                    <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2 py-1 rounded-md">👨‍🍳 Hazırlanır</span>
                                @elseif($order->status === 'completed')
                                    <span class="bg-green-100 text-green-800 text-xs font-medium px-2 py-1 rounded-md">✅ Tamamlandı</span>
                                @else
                                    <span class="bg-red-100 text-red-800 text-xs font-medium px-2 py-1 rounded-md">❌ Ləğv edildi</span>
                                @endif
                            </td>
                            
                            <!-- Sürətli Status Dəyişdirmə Düymələri (Form) -->
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="inline-flex gap-1">
                                    @csrf
                                    @method('PATCH')
                                    
                                    @if($order->status === 'pending')
                                        <button type="submit" name="status" value="accepted" class="bg-blue-600 hover:bg-blue-700 text-white text-xs px-2.5 py-1.5 rounded-lg font-medium shadow-sm transition-colors">Təsdiqlə</button>
                                        <button type="submit" name="status" value="cancelled" class="bg-red-500 hover:bg-red-600 text-white text-xs px-2.5 py-1.5 rounded-lg font-medium shadow-sm transition-colors" onclick="return confirm('Sifarişi ləğv etmək istədiyinizdən əminsiniz?')">Ləğv et</button>
                                    @endif

                                    @if($order->status === 'accepted')
                                        <button type="submit" name="status" value="completed" class="bg-green-600 hover:bg-green-700 text-white text-xs px-2.5 py-1.5 rounded-lg font-medium shadow-sm transition-colors">Tamamla</button>
                                    @endif

                                    @if(in_array($order->status, ['completed', 'cancelled']))
                                        <span class="text-xs text-gray-400 italic">Arxivlənib</span>
                                    @endif
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-gray-400">
                                🔍 Bu kateqoriyaya uyğun heç bir aktiv sifariş tapılmadı.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Səhifələmə (Pagination) linkləri -->
        @if($orders->hasPages())
            <div class="px-6 py-4 bg-gray-50 border-t">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</div>
@endsection