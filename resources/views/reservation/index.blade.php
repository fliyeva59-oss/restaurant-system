<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masa Rezervasiyası - GustoPlatform</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-900 font-sans antialiased text-gray-100 min-h-screen">

    <!-- HEADER / NAV -->
    <header class="bg-gray-800 border-b border-gray-700 sticky top-0 z-50 shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-xl font-black text-orange-500 flex items-center gap-2">
                <i class="fa-solid fa-calendar-days"></i> GUSTO REZERVASIYA SİSTEMİ
            </h1>
            <a href="/dashboard" class="text-sm bg-gray-700 hover:bg-gray-600 text-gray-200 px-4 py-2 rounded-xl transition border border-gray-600 flex items-center gap-2">
                <i class="fa-solid fa-arrow-left"></i> Panelə Qayıt
            </a>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="max-w-7xl mx-auto px-4 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- 📝 1. REZERVASİYA FORMU (5 Sütun) -->
            <div class="lg:col-span-5">
                <div class="bg-gray-800 border border-gray-700 rounded-2xl p-6 shadow-lg sticky top-24">
                    <h3 class="text-lg font-black text-white mb-4 flex items-center gap-2 uppercase tracking-wide border-b border-gray-700 pb-3">
                        <i class="fa-solid fa-pen-to-square text-orange-500"></i> Yeni Rezervasiya
                    </h3>
                    
                    @if(session('success'))
                        <div class="bg-green-500/10 border border-green-500/30 text-green-400 p-4 rounded-xl text-sm font-bold mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('reservation.store') }}" method="POST" class="space-y-4">
                        @csrf

                        <!-- Ad Soyad (Boş gəlir - Avtomatik admin adı yazılmır) -->
                        <div>
                            <label for="customer_name" class="block text-xs font-black text-gray-400 uppercase tracking-wider mb-1.5">Adınız və Soyadınız</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-500"><i class="fa-solid fa-user"></i></span>
                                <input type="text" name="customer_name" id="customer_name" class="w-full bg-gray-900 border @error('customer_name') border-red-500 @else border-gray-700 @enderror rounded-xl pl-10 pr-4 py-2.5 text-sm text-white focus:outline-none focus:border-orange-500 transition font-sans" placeholder="Məs: Əli Məmmədov" value="{{ old('customer_name') }}" required>
                            </div>
                            @error('customer_name') <p class="text-xs text-red-400 mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Telefon -->
                        <div>
                            <label for="customer_phone" class="block text-xs font-black text-gray-400 uppercase tracking-wider mb-1.5">Telefon Nömrəniz</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-500"><i class="fa-solid fa-phone"></i></span>
                                <input type="text" name="customer_phone" id="customer_phone" class="w-full bg-gray-900 border @error('customer_phone') border-red-500 @else border-gray-700 @enderror rounded-xl pl-10 pr-4 py-2.5 text-sm text-white focus:outline-none focus:border-orange-500 transition font-sans" placeholder="Məs: +994 50 123 45 67" value="{{ old('customer_phone') }}" required>
                            </div>
                            @error('customer_phone') <p class="text-xs text-red-400 mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <!-- 🪑 Masa Seçimi (Tam Sığortalanmış və Aktiv Siyahı) -->
                        <div>
                            <label for="table_id" class="block text-xs font-black text-gray-400 uppercase tracking-wider mb-1.5">Masa Seçin</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-500"><i class="fa-solid fa-chair"></i></span>
                                <select name="table_id" id="table_id" class="w-full bg-gray-900 border @error('table_id') border-red-500 @else border-gray-700 @enderror rounded-xl pl-10 pr-4 py-2.5 text-sm text-white focus:outline-none focus:border-orange-500 transition appearance-none cursor-pointer font-sans" required>
                                    
                                    @php $tables = \App\Models\Table::all(); @endphp

                                    @if($tables->isEmpty())
                                        <option value="" class="text-red-400 font-bold">⚠️ Bazada masa tapılmadı! (Database boşdur)</option>
                                    @else
                                        <option value="" class="text-gray-500">-- Bir Masa Seçin --</option>
                                        @foreach($tables as $table)
                                            <option value="{{ $table->id }}" {{ old('table_id') == $table->id ? 'selected' : '' }} class="bg-gray-800 text-white">
                                                Masa {{ $table->name ?? $table->table_number ?? $table->id }} 
                                                ({{ $table->seats ?? $table->capacity ?? 4 }} Nəfərlik) 
                                                {{ isset($table->is_reserved) && $table->is_reserved ? ' - [Məşğul]' : '' }}
                                            </option>
                                        @endforeach
                                    @endif

                                </select>
                                <span class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-500 pointer-events-none"><i class="fa-solid fa-chevron-down text-xs"></i></span>
                            </div>
                            @error('table_id') <p class="text-xs text-red-400 mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Tarix və Saat -->
                        <div class="grid grid-cols-2 gap-4">
                            <!-- Tarix -->
                            <div>
                                <label for="reservation_date" class="block text-xs font-black text-gray-400 uppercase tracking-wider mb-1.5">Tarix</label>
                                <input type="date" name="reservation_date" id="reservation_date" class="w-full bg-gray-900 border @error('reservation_date') border-red-500 @else border-gray-700 @enderror rounded-xl px-3 py-2.5 text-sm text-white focus:outline-none focus:border-orange-500 transition font-sans cursor-pointer" value="{{ old('reservation_date', now()->format('Y-m-d')) }}" min="{{ now()->format('Y-m-d') }}" required>
                                @error('reservation_date') <p class="text-xs text-red-400 mt-1 font-bold">{{ $message }}</p> @enderror
                            </div>

                            <!-- Saat -->
                            <div>
                                <label for="reservation_time" class="block text-xs font-black text-gray-400 uppercase tracking-wider mb-1.5">Saat</label>
                                <input type="time" name="reservation_time" id="reservation_time" class="w-full bg-gray-900 border @error('reservation_time') border-red-500 @else border-gray-700 @enderror rounded-xl px-3 py-2.5 text-sm text-white focus:outline-none focus:border-orange-500 transition font-sans cursor-pointer" value="{{ old('reservation_time') }}" required>
                                @error('reservation_time') <p class="text-xs text-red-400 mt-1 font-bold">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <!-- Qonaq Sayı -->
                        <div>
                            <label for="guests_count" class="block text-xs font-black text-gray-400 uppercase tracking-wider mb-1.5">Qonaq Sayı</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-500"><i class="fa-solid fa-users"></i></span>
                                <input type="number" name="guests_count" id="guests_count" class="w-full bg-gray-900 border @error('guests_count') border-red-500 @else border-gray-700 @enderror rounded-xl pl-10 pr-4 py-2.5 text-sm text-white focus:outline-none focus:border-orange-500 transition font-sans" min="1" max="20" value="{{ old('guests_count', 1) }}" required>
                            </div>
                            @error('guests_count') <p class="text-xs text-red-400 mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <button type="submit" class="w-full bg-orange-600 hover:bg-orange-500 text-white font-bold py-3 px-4 rounded-xl transition flex items-center justify-center gap-2 cursor-pointer text-sm uppercase tracking-wider font-sans border-0 shadow-md active:scale-95 mt-2">
                            <i class="fa-solid fa-paper-plane"></i> Rezervasiya Göndər
                        </button>
                    </form>
                </div>
            </div>

            <!-- 📜 2. MÜŞTƏRİNİN ÖZ REZERVASİYA TARİXÇƏSİ (7 Sütun) -->
            <div class="lg:col-span-7">
                <div class="bg-gray-800 border border-gray-700 rounded-2xl p-6 shadow-lg">
                    <h3 class="text-lg font-black text-white mb-4 flex items-center gap-2 uppercase tracking-wide border-b border-gray-700 pb-3">
                        <i class="fa-solid fa-clock-rotate-left text-orange-500"></i> Rezervasiya Tarixçəniz
                    </h3>

                    <div class="overflow-x-auto rounded-xl border border-gray-700/60">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr>
                                    <th class="bg-gray-900 text-gray-400 text-xs font-black uppercase tracking-wider px-4 py-3 border-b border-gray-700">Masa</th>
                                    <th class="bg-gray-900 text-gray-400 text-xs font-black uppercase tracking-wider px-4 py-3 border-b border-gray-700">Tarix / Saat</th>
                                    <th class="bg-gray-900 text-gray-400 text-xs font-black uppercase tracking-wider px-4 py-3 border-b border-gray-700">Qonaq</th>
                                    <th class="bg-gray-900 text-gray-400 text-xs font-black uppercase tracking-wider px-4 py-3 border-b border-gray-700 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-700/50">
                                @forelse($myReservations as $res)
                                    <tr class="hover:bg-gray-700/30 transition">
                                        <td class="px-4 py-3.5 font-bold text-orange-400 text-sm">
                                            {{ $res->table->name ?? $res->table->table_number ?? 'Masa #' . $res->table_id }}
                                        </td>
                                        <td class="px-4 py-3.5 text-sm text-gray-200">
                                            <span class="block font-medium"><i class="fa-regular fa-calendar text-gray-500 mr-1"></i> {{ \Carbon\Carbon::parse($res->reservation_date)->format('d.m.Y') }}</span>
                                            <span class="text-xs text-gray-400 block mt-0.5"><i class="fa-regular fa-clock text-gray-500 mr-1"></i> {{ \Carbon\Carbon::parse($res->reservation_time)->format('H:i') }}</span>
                                        </td>
                                        <td class="px-4 py-3.5 text-sm font-semibold text-gray-300">
                                            {{ $res->guests_count }} nəfər
                                        </td>
                                        <td class="px-4 py-3.5 text-center">
                                            @if($res->status === 'pending')
                                                <span class="bg-amber-500/10 text-amber-400 border border-amber-500/20 px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider">Gözləmədə</span>
                                            @elseif($res->status === 'confirmed')
                                                <span class="bg-green-500/10 text-green-400 border border-green-500/20 px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider">Təsdiqləndi</span>
                                            @elseif($res->status === 'rejected')
                                                <span class="bg-red-500/10 text-red-400 border border-red-500/20 px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider">İmtina</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-10 text-gray-500 text-sm">
                                            <i class="fa-solid fa-folder-open text-2xl mb-2 block text-gray-600"></i>
                                            Hələ ki heç bir rezervasiya sorğunuz yoxdur.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </main>

</body>
</html>