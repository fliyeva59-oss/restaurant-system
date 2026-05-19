@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row mb-4 text-center">
        <div class="col-12">
            <h2 class="fw-bold">Zəhmət olmasa əyləşdiyiniz masanı seçin</h2>
            <p class="text-muted">Masanı seçdikdən sonra menyudan sifarişinizi verə bilərsiniz.</p>
        </div>
    </div>

    <!-- 📊 Status Məlumat Paneli -->
    <div class="d-flex justify-content-center gap-4 mb-5">
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-success p-2" style="width: 20px; height: 20px; border-radius: 50%;"> </span>
            <span>Boş Masalar</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-danger p-2" style="width: 20px; height: 20px; border-radius: 50%;"> </span>
            <span>Dolu Masalar</span>
        </div>
    </div>

    <!-- ❌ Xəta və ya ✅ Uğur Mesajları -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- 🪑 Masaların Grid Sistemi -->
    <div class="row g-4">
        @forelse($tables as $table)
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card h-100 text-center shadow-sm border-2 {{ $table->is_reserved ? 'border-danger' : 'border-success' }}">
                    <div class="card-header {{ $table->is_reserved ? 'bg-danger text-white' : 'bg-success text-white' }} fw-bold">
                        {{ $table->name }} <!-- Controller-də getTableNumberAttribute yazdıq, name də işləyər -->
                    </div>
                    <div class="card-body d-flex flex-column justify-content-between py-4">
                        <div class="mb-3">
                            <i class="bi bi-door-closed fs-1 {{ $table->is_reserved ? 'text-danger' : 'text-success' }}"></i>
                            <p class="card-text mt-2 mb-0"><strong>Tutumu:</strong> {{ $table->seats }} nəfərlik</p>
                            <p class="card-text">
                                <small class="text-muted">
                                    Status: {{ $table->is_reserved ? 'Hazırda Doludur' : 'Aktiv / Boş' }}
                                </small>
                            </p>
                        </div>

                        <!-- 🛠️ Müştəri Seçim Formu -->
                        @if($table->is_reserved)
                            <button class="btn btn-secondary w-100" disabled>Masa Doludur</button>
                        @else
                            <form action="{{ route('tables.reserve', $table->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-success w-100 fw-bold">
                                    Masanı Seç və Sifariş Et
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <div class="alert alert-warning py-4">Sistemdə heç bir masa tapılmadı.</div>
            </div>
        @endforelse
    </div>
</div>
@endsection