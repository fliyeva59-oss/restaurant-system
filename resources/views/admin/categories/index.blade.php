<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kateqoriyaların İdarə Edilməsi - Admin Panel</title>
    <!-- Tailwind CSS v4 və FontAwesome İkonları -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .transition-all-custom { transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1); }
        .modal { display: none; }
        .modal.active { display: flex; }
    </style>
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-800">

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
                    
                    <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3.5 px-3.5 py-3 text-slate-400 hover:bg-slate-800/60 hover:text-white rounded-xl transition-all-custom decoration-none group">
                        <i class="fa-solid fa-receipt text-lg text-slate-500 group-hover:text-orange-500 transition-colors"></i> 
                        <span>Bütün Sifarişlər</span>
                    </a>
                    
                    <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3.5 px-3.5 py-3 bg-gradient-to-r from-orange-500 to-amber-500 text-white rounded-xl shadow-md shadow-orange-500/10 transition-all-custom decoration-none">
                        <i class="fa-solid fa-layer-group text-lg"></i> 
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
                    <div class="text-xs font-bold text-orange-500 uppercase tracking-widest mb-1">Struktur tənzimləmələri</div>
                    <h1 class="text-3xl font-black text-slate-900 tracking-tight flex items-center gap-2.5">
                        <i class="fa-solid fa-layer-group text-slate-400 text-2xl"></i> Menyular və Kateqoriyalar
                    </h1>
                </div>
                
                <!-- Yeni Kateqoriya Düyməsi -->
                <button onclick="openModal('createModal')" class="flex items-center gap-2 bg-slate-900 hover:bg-orange-600 text-white font-bold text-sm px-5 py-3 rounded-2xl shadow-md hover:shadow-orange-500/20 transition-all-custom cursor-pointer group">
                    <i class="fa-solid fa-plus group-hover:rotate-90 transition-transform"></i>
                    <span>Yeni Kateqoriya</span>
                </button>
            </div>

            {{-- Uğur və ya Səhv Bildirişləri --}}
            @if(session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl flex items-center gap-3 text-sm font-semibold shadow-xs">
                    <div class="w-7 h-7 bg-emerald-500 rounded-lg flex items-center justify-center text-white"><i class="fa-solid fa-check text-xs"></i></div>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl flex items-center gap-3 text-sm font-semibold shadow-xs">
                    <div class="w-7 h-7 bg-rose-500 rounded-lg flex items-center justify-center text-white"><i class="fa-solid fa-triangle-exclamation text-xs"></i></div>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl space-y-1 text-sm font-semibold shadow-xs">
                    @foreach ($errors->all() as $error)
                        <div class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-rose-600 rounded-full"></span>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            {{-- KATEGORİYA SİYAHISI --}}
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-folder text-orange-500"></i> Aktiv Menyu Kateqoriyaları
                    </h3>
                    <span class="text-xs bg-slate-200/80 text-slate-600 font-bold px-2.5 py-1 rounded-lg">Cəmi: {{ count($categories) }}</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-slate-50/70 border-b border-slate-100 text-slate-400 font-bold text-xs uppercase tracking-wider">
                                <th class="p-4.5 pl-6 w-24">ID</th>
                                <th class="p-4.5">Kateqoriya Adı</th>
                                <th class="p-4.5">Məhsul Sayı</th>
                                <th class="p-4.5 text-right pr-6 w-48">Əməliyyatlar</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                            @forelse($categories as $category)
                                <tr class="hover:bg-slate-50/40 transition-colors group">
                                    <!-- ID -->
                                    <td class="p-4.5 pl-6 font-bold text-slate-400 font-mono text-xs">#{{ $category->id }}</td>
                                    
                                    <!-- Kateqoriya Adı -->
                                    <td class="p-4.5 font-bold text-slate-900 text-base">{{ $category->name }}</td>
                                    
                                    <!-- Məhsul Sayı -->
                                    <td class="p-4.5">
                                        <span class="inline-flex items-center gap-1.5 bg-slate-100 text-slate-700 px-3 py-1 rounded-xl text-xs font-bold border border-slate-200/40">
                                            <i class="fa-solid fa-burger text-[10px] text-slate-400"></i> {{ $category->products_count ?? 0 }} məhsul
                                        </span>
                                    </td>
                                    
                                    <!-- Düymələr -->
                                    <td class="p-4.5 text-right pr-6">
                                        <div class="flex items-center justify-end gap-2">
                                            <!-- Redaktə et -->
                                            <button onclick="openEditModal({{ $category->id }}, '{{ $category->name }}')" class="p-2 text-slate-500 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all-custom cursor-pointer" title="Redaktə et">
                                                <i class="fa-solid fa-pen-to-square text-base"></i>
                                            </button>

                                            <!-- Sil -->
                                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Bu kateqoriyanı silmək istədiyinizdən əminsiniz? Bu əməliyyat aid olan bütün məhsulları da siləcək!')" class="inline-block m-0">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-2 text-slate-500 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-all-custom cursor-pointer" title="Sil">
                                                    <i class="fa-solid fa-trash-can text-base"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="p-12 text-center text-slate-400 font-medium">
                                        <div class="flex flex-col items-center justify-center gap-3">
                                            <div class="w-12 h-12 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center text-xl">
                                                <i class="fa-solid fa-layer-group"></i>
                                            </div>
                                            <span>Heç bir kateqoriya tapılmadı. Yeni birini əlavə edin.</span>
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

    {{-- 🔥 MODAL 1: YENİ KATEQORİYA (HƏM DƏ MƏHSUL DAXİL EDİR) --}}
    <div id="createModal" class="modal fixed inset-0 bg-slate-900/60 backdrop-blur-xs items-center justify-center p-4 z-50">
        <div class="bg-white rounded-3xl max-w-lg w-full shadow-2xl p-6 border border-slate-100 transform transition-all space-y-4 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-folder-plus text-orange-500"></i> Yeni Kateqoriya & İlk Məhsul
                </h3>
                <button type="button" onclick="closeModal('createModal')" class="text-slate-400 hover:text-slate-600 text-sm cursor-pointer"><i class="fa-solid fa-xmark text-lg"></i></button>
            </div>
            
            {{-- ENCTYPE yükləmə üçün bura əlavə edildi --}}
            <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                
                {{-- KATEQORİYA ADI --}}
                <div class="space-y-1.5 bg-orange-50/40 p-3 rounded-2xl border border-orange-100/50">
                    <label class="text-xs font-bold text-orange-700 uppercase tracking-wider flex items-center gap-1"><i class="fa-solid fa-folder"></i> Kateqoriya Adı *</label>
                    <input type="text" name="category_name" required placeholder="Məs: İçkilər, Kabablar..." 
                           class="w-full bg-white border border-slate-200 focus:border-orange-500 text-sm font-semibold rounded-xl p-3 outline-none transition-all-custom">
                </div>

                <div class="border-b border-slate-100 my-1"></div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-widest block">Bu Kateqoriyaya aid ilk məhsul</span>

                {{-- MƏHSUL ADI VƏ QİYMƏTİ --}}
                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Məhsulun Adı *</label>
                        <input type="text" name="product_name" required placeholder="Məs: Coca-Cola 330ml" 
                               class="w-full bg-slate-50 border border-slate-200 focus:border-orange-500 focus:bg-white text-sm font-semibold rounded-xl p-3 outline-none transition-all-custom">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Qiyməti (AZN) *</label>
                        <input type="number" step="0.01" min="0" name="price" required placeholder="Məs: 2.50" 
                               class="w-full bg-slate-50 border border-slate-200 focus:border-orange-500 focus:bg-white text-sm font-semibold rounded-xl p-3 outline-none transition-all-custom">
                    </div>
                </div>

                {{-- STATUS VƏ ŞƏKİL --}}
                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Status *</label>
                        <select name="status" required class="w-full bg-slate-50 border border-slate-200 focus:border-orange-500 focus:bg-white text-sm font-semibold rounded-xl p-3 outline-none transition-all-custom">
                            <option value="active">Aktiv (Menyuda göstər)</option>
                            <option value="inactive">Passiv (Gizlət)</option>
                        </select>
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Məhsul Şəkli</label>
                        <input type="file" name="image" accept="image/*"
                               class="w-full bg-slate-50 border border-slate-200 text-xs text-slate-500 file:mr-2 file:py-1 file:px-2 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100 rounded-xl p-1.5 outline-none transition-all-custom">
                    </div>
                </div>

                {{-- AÇIQLAMA --}}
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Məhsulun Açıqlaması / Tərkibi</label>
                    <textarea name="desc" rows="2" placeholder="Məhsul haqqında qısa məlumat..." 
                              class="w-full bg-slate-50 border border-slate-200 focus:border-orange-500 focus:bg-white text-sm font-semibold rounded-xl p-3 outline-none transition-all-custom resize-none"></textarea>
                </div>
                
                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" onclick="closeModal('createModal')" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition-all-custom cursor-pointer">Ləğv et</button>
                    <button type="submit" class="px-5 py-2.5 bg-orange-500 hover:bg-orange-600 text-white font-bold text-xs rounded-xl shadow-sm transition-all-custom cursor-pointer">Birlikdə Yadda Saxla</button>
                </div>
            </form>
        </div>
    </div>

    {{-- 🛠️ MODAL 2: REDAKTƏ ET (CONTROLLER UYĞUNLAŞDIRILDI) --}}
    <div id="editModal" class="modal fixed inset-0 bg-slate-900/60 backdrop-blur-xs items-center justify-center p-4 z-50">
        <div class="bg-white rounded-3xl max-w-md w-full shadow-2xl p-6 border border-slate-100 transform transition-all space-y-5">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-pen-to-square text-blue-500"></i> Kateqoriyanı Yenilə
                </h3>
                <button type="button" onclick="closeModal('editModal')" class="text-slate-400 hover:text-slate-600 text-sm cursor-pointer"><i class="fa-solid fa-xmark text-lg"></i></button>
            </div>
            
            <form id="editForm" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Kateqoriya Adı</label>
                    {{-- name="name" dəyəri controller-ə uyğun olaraq name="category_name" edildi --}}
                    <input type="text" id="edit_name" name="category_name" required 
                           class="w-full bg-slate-50 border border-slate-200 focus:border-blue-500 focus:bg-white text-sm font-semibold rounded-2xl p-3.5 outline-none transition-all-custom">
                </div>
                
                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModal('editModal')" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition-all-custom cursor-pointer">Bağla</button>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-sm transition-all-custom cursor-pointer">Yenilə</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL SCRIPT (JavaScript ilə idarəetmə) --}}
    <script>
        function openModal(id) {
            document.getElementById(id).classList.add('active');
        }

        function closeModal(id) {
            document.getElementById(id).classList.remove('active');
        }

        function openEditModal(id, name) {
            // Dinamik olaraq formun action linkini təyin edirik
            let form = document.getElementById('editForm');
            form.action = `/admin/categories/${id}`;
            
            // Input dəyərini doldururuq
            document.getElementById('edit_name').value = name;
            
            // Modalı açırıq
            openModal('editModal');
        }

        // Modal xaricinə klik edəndə bağlanması üçün
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.classList.remove('active');
            }
        }
    </script>
</body>
</html>