<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
            <span>{{ __('GustoPlatform — Xoş Gəldiniz!') }}</span>
            <span class="text-sm bg-orange-100 text-orange-800 px-3 py-1 rounded-full font-medium">✨ Sadiqlik Balı: {{ $userPoints ?? 0 }} XP</span>
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- 1. Xoş gəldin və Sürətli Keçid Kartı -->
            <div class="bg-gradient-to-r from-orange-500 to-amber-600 rounded-2xl shadow-md p-6 md:p-8 text-white mb-8">
                <h1 class="text-2xl md:text-3xl font-bold mb-2">Dadlı Təamlar Dünyasına Addım Atın!</h1>
                <p class="text-orange-100 mb-6 max-w-xl">GustoPlatform vasitəsilə masanızdan QR menyunu incələyə, öncədən rezervasiya edə və ya sifarişlərinizi asanlıqla idarə edə bilərsiniz.</p>
                
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('categories.index') }}" class="bg-white text-orange-600 font-semibold px-5 py-2.5 rounded-xl shadow-sm hover:bg-orange-50 transition duration-200">
                        🍔 Menyunu İncələ
                    </a>
                    <a href="{{ route('reservation.index') }}" class="bg-transparent border border-white text-white font-semibold px-5 py-2.5 rounded-xl hover:bg-white/10 transition duration-200">
                        📅 Masa Rezerv Et
                    </a>
                </div>
            </div>

            <!-- 2. Müştəri Statistikası / Vəziyyət Kartları -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Kart 1: Aktiv Rezervasiyalar -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-400 uppercase tracking-wider">Aktiv Rezervasiyanız</p>
                        <h3 class="text-xl font-bold text-gray-800 mt-1">{{ $activeReservations ?? 0 }} Aktiv</h3>
                    </div>
                    <div class="p-3 bg-emerald-50 rounded-lg text-emerald-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                </div>

                <!-- Kart 2: Səbətdəki Məhsullar -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-400 uppercase tracking-wider">Səbətiniz</p>
                        <h3 class="text-xl font-bold text-gray-800 mt-1">{{ $cartItemsCount ?? 0 }} Məhsul</h3>
                    </div>
                    <div class="p-3 bg-orange-50 rounded-lg text-orange-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 0a2 2 0 110 4 2 2 0 010-4z"></path></svg>
                    </div>
                </div>

                <!-- Kart 3: Sürətli Dəstək -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-400 uppercase tracking-wider">Hesab Tənzimləmələri</p>
                        <a href="{{ route('profile.edit') }}" class="text-sm font-semibold text-orange-600 hover:text-orange-700 mt-1 block underline">Profili Yenilə →</a>
                    </div>
                    <div class="p-3 bg-blue-50 rounded-lg text-blue-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                </div>
            </div>

            <!-- 3. Son Fəaliyyətlər Bölməsi -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-gray-900">Masa Rezervasiya Statusunuz</h3>
                    <a href="{{ route('reservation.index') }}" class="text-sm text-orange-600 hover:underline">Hamısına bax</a>
                </div>
                
                <!-- Əgər rezervasiya yoxdursa görünəcək hissə (Sadə dizayn) -->
                <div class="text-center py-8 text-gray-500">
                    <p class="mb-3">Hazırda aktiv masa rezervasiyanız tapılmadı.</p>
                    <a href="{{ route('reservation.index') }}" class="inline-flex items-center text-sm font-semibold text-orange-600 hover:text-orange-700">
                        İndi masa seçin 
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>