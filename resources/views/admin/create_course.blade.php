@extends('layouts.app')

@section('content')
<div class="screen admin-screen">
    
    <!-- HEADER -->
    <header class="admin-header">
        <div style="display: flex; align-items: center; gap: 15px;">
            <a href="{{ route('admin.home') }}" style="color: white; text-decoration: none;">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="24" height="24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
            </a>
            <h2 style="margin: 0; font-size: 1rem; font-weight: 700;">AJUKAN MATERI BARU</h2>
        </div>
    </header>

    <main class="admin-content">
        
        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="split-layout">
            
            <!-- BAGIAN KIRI: FORMULIR -->
            <div class="form-section">
                <div class="card-container">
                    <h3 class="card-title">Formulir Pengajuan</h3>
                    <p class="card-subtitle">Isi data materi yang ingin diajukan ke Developer.</p>

                    <form action="{{ route('admin.course.store') }}" method="POST">
                        @csrf
                        
                        <div class="form-group">
                            <label>Judul Materi / Mata Kuliah</label>
                            <input type="text" name="title" class="admin-input" placeholder="Contoh: Algoritma Lanjut, Data Science Basic..." required>
                        </div>

                        <div class="form-group">
                            <label>Opsi Karakter Game</label>
                            <div class="radio-group">
                                <label class="radio-card">
                                    <input type="radio" name="character_choice" value="Renji & Yui" checked>
                                    <span class="radio-label">Renji & Yui (Default)</span>
                                </label>
                                <label class="radio-card">
                                    <input type="radio" name="character_choice" value="Renji Saja">
                                    <span class="radio-label">Renji Saja</span>
                                </label>
                                <label class="radio-card">
                                    <input type="radio" name="character_choice" value="Yui Saja">
                                    <span class="radio-label">Yui Saja</span>
                                </label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Deskripsi & Link File</label>
                            <textarea name="description" rows="5" class="admin-input" placeholder="Jelaskan detail materi. Sertakan link Google Drive jika ada.&#10;Pastikan file sudah dipisah per Level (Pemula/Menengah/Ahli)." required></textarea>
                            <p class="input-hint">*Pastikan file materi sudah terpisah untuk per levelnya.</p>
                        </div>

                        <button type="submit" class="btn-submit-admin">
                            KIRIM KE DEVELOPER
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" /></svg>
                        </button>
                    </form>
                </div>
            </div>

            <!-- BAGIAN KANAN: RIWAYAT -->
            <div class="history-section">
                <h3 class="section-heading">Riwayat Pengajuan</h3>
                
                <div class="history-list">
                    @forelse($submissions as $item)
                        <div class="history-card">
                            <div class="history-header">
                                <span class="history-date">{{ $item->created_at->format('d M Y') }}</span>
                                
                                <!-- BADGE STATUS WARNA-WARNI -->
                                @php
                                    $badgeClass = 'bg-gray';
                                    if($item->status == 'ACC') $badgeClass = 'bg-green';
                                    elseif($item->status == 'REVISI MATERI') $badgeClass = 'bg-yellow';
                                    elseif($item->status == 'MATERI DITOLAK') $badgeClass = 'bg-red';
                                    elseif($item->status == 'DALAM PENGEMBANGAN') $badgeClass = 'bg-blue';
                                @endphp
                                <span class="status-badge {{ $badgeClass }}">{{ $item->status }}</span>
                            </div>
                            
                            <h4 class="history-title">{{ $item->title }}</h4>
                            <p class="history-char">Karakter: {{ $item->character_choice }}</p>
                            <p class="history-desc">"{{ Str::limit($item->description, 60) }}"</p>
                        </div>
                    @empty
                        <div class="empty-state">Belum ada riwayat pengajuan.</div>
                    @endforelse
                </div>
            </div>

        </div>
    </main>
</div>

<style>
    /* Layout Utama */
    .admin-screen { background-color: #F1F5F9; min-height: 100vh; display: flex; flex-direction: column; }
    .admin-header { background-color: #1E293B; padding: 20px 25px; color: white; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
    .admin-content { padding: 25px; flex-grow: 1; overflow-y: auto; }

    /* Alert */
    .alert-success { background-color: #dcfce7; color: #166534; padding: 12px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #bbf7d0; font-weight: 600; }

    /* Split Layout Desktop */
    .split-layout { display: flex; flex-direction: column; gap: 30px; }
    
    /* Form Card */
    .card-container { background: white; padding: 25px; border-radius: 16px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); border: 1px solid #E2E8F0; }
    .card-title { margin: 0; font-size: 1.2rem; color: #1E293B; font-weight: 800; }
    .card-subtitle { margin: 5px 0 20px 0; font-size: 0.9rem; color: #64748B; }

    /* Inputs */
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; font-weight: 700; color: #334155; margin-bottom: 8px; font-size: 0.9rem; }
    .admin-input { width: 100%; padding: 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 0.95rem; font-family: 'Inter', sans-serif; transition: border 0.2s; }
    .admin-input:focus { outline: none; border-color: #10B981; box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1); }
    .input-hint { font-size: 0.8rem; color: #F59E0B; margin-top: 5px; font-style: italic; }

    /* Radio Group */
    .radio-group { display: flex; flex-wrap: wrap; gap: 10px; }
    .radio-card { flex: 1; min-width: 120px; cursor: pointer; position: relative; }
    .radio-card input { position: absolute; opacity: 0; cursor: pointer; }
    .radio-label { display: block; padding: 10px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; text-align: center; font-size: 0.9rem; font-weight: 600; color: #64748B; transition: all 0.2s; }
    .radio-card input:checked ~ .radio-label { background: #ECFDF5; border-color: #10B981; color: #065F46; }

    /* Submit Button */
    .btn-submit-admin { width: 100%; padding: 14px; background: #10B981; color: white; border: none; border-radius: 10px; font-weight: 800; font-size: 1rem; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px; transition: background 0.2s; box-shadow: 0 4px 10px rgba(16, 185, 129, 0.3); }
    .btn-submit-admin:hover { background: #059669; }

    /* History Section */
    .section-heading { font-size: 1.1rem; color: #334155; font-weight: 800; margin-bottom: 15px; border-left: 4px solid #1E293B; padding-left: 10px; }
    .history-list { display: flex; flex-direction: column; gap: 15px; }
    
    .history-card { background: white; padding: 15px 20px; border-radius: 12px; border: 1px solid #E2E8F0; border-left: 4px solid #CBD5E1; transition: transform 0.2s; }
    .history-card:hover { transform: translateX(5px); }
    
    .history-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; }
    .history-date { font-size: 0.8rem; color: #94A3B8; font-weight: 600; }
    
    .status-badge { font-size: 0.7rem; padding: 3px 8px; border-radius: 4px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; }
    .bg-gray { background: #E2E8F0; color: #475569; } /* Menunggu */
    .bg-green { background: #DCFCE7; color: #166534; } /* ACC */
    .bg-yellow { background: #FEF9C3; color: #A16207; } /* Revisi */
    .bg-red { background: #FEE2E2; color: #991B1B; } /* Ditolak */
    .bg-blue { background: #DBEAFE; color: #1E40AF; } /* Dalam Pengembangan */

    .history-title { margin: 0; font-size: 1rem; color: #1E293B; font-weight: 700; }
    .history-char { font-size: 0.85rem; color: #64748B; margin: 2px 0; }
    .history-desc { font-size: 0.85rem; color: #475569; font-style: italic; margin-top: 8px; }
    .empty-state { text-align: center; color: #94A3B8; font-style: italic; margin-top: 20px; }

    /* Responsive */
    @media (min-width: 900px) {
        .split-layout { flex-direction: row; align-items: flex-start; }
        .form-section { flex: 3; }
        .history-section { flex: 2; height: calc(100vh - 120px); overflow-y: auto; padding-right: 5px; }
    }
</style>
@endsection