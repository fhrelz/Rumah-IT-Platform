@extends('layouts.app')

@section('content')
<div class="screen admin-screen">
    
    <!-- HEADER ADMIN (Sama dengan Home Admin) -->
    <header class="admin-header">
        <div style="display: flex; align-items: center; gap: 15px;">
            <a href="{{ route('admin.home') }}" style="color: white; text-decoration: none;">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="24" height="24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
            </a>
            <h2 style="margin: 0; font-size: 1rem; font-weight: 700;">MONITORING BANTUAN</h2>
        </div>
    </header>

    <main class="admin-content">
        
        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- List Tiket -->
        <div class="ticket-list">
            @forelse($tickets as $ticket)
                <!-- Class 'resolved-ticket' akan membuat tiket pudar jika statusnya selesai -->
                <div class="ticket-card {{ $ticket->status == 'resolved' ? 'resolved-ticket' : '' }}">
                    
                    <!-- Header Kartu: Status & Tanggal -->
                    <div class="ticket-header">
                        <div class="ticket-meta">
                            <span class="ticket-id">#{{ $ticket->id }}</span>
                            <span class="ticket-date">{{ $ticket->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        
                        <!-- Badge Status -->
                        @if($ticket->status == 'pending')
                            <span class="status-badge bg-yellow">Menunggu</span>
                        @elseif($ticket->status == 'processed')
                            <span class="status-badge bg-blue">Ditindaklanjuti</span>
                        @elseif($ticket->status == 'resolved')
                            <span class="status-badge bg-green">Selesai</span>
                        @endif
                    </div>

                    <!-- Info User & Keluhan -->
                    <div class="ticket-body">
                        <div class="user-row">
                            <div class="user-avatar-small">
                                <!-- Initials -->
                                {{ substr($ticket->user->name, 0, 1) }}
                            </div>
                            <div class="user-details-text">
                                <strong>{{ $ticket->user->name }}</strong>
                                <span class="text-xs text-gray-500">{{ $ticket->user->email }}</span>
                            </div>
                        </div>
                        
                        <div class="complaint-box">
                            <div class="complaint-cat">Kategori: {{ $ticket->category }}</div>
                            <p class="complaint-desc">"{{ $ticket->description }}"</p>
                        </div>
                    </div>

                    <!-- Area Respon Admin -->
                    <div class="admin-action-area">
                        <form action="{{ route('admin.ticket.update', $ticket->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="form-group">
                                <label>Respon Admin:</label>
                                <textarea name="admin_response" rows="2" class="admin-input" placeholder="Tulis tanggapan/catatan...">{{ $ticket->admin_response }}</textarea>
                            </div>

                            <div class="action-row">
                                <select name="status" class="status-select" onchange="this.form.submit()">
                                    <option value="pending" {{ $ticket->status == 'pending' ? 'selected' : '' }}>Menunggu</option>
                                    <option value="processed" {{ $ticket->status == 'processed' ? 'selected' : '' }}>Ditindaklanjuti</option>
                                    <option value="resolved" {{ $ticket->status == 'resolved' ? 'selected' : '' }}>Selesai</option>
                                </select>
                                <button type="submit" class="btn-save-mini">Simpan</button>
                            </div>
                        </form>

                        @if($ticket->status == 'resolved')
                            <div class="resolved-info">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="14" height="14"><path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12zm13.36-1.814a.75.75 0 10-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 00-1.06 1.06l2.25 2.25a.75.75 0 001.14-.094l3.75-5.25z" clip-rule="evenodd" /></svg>
                                <span>Laporan selesai pada: {{ $ticket->updated_at->format('d M Y') }}</span>
                            </div>
                        @endif
                    </div>

                </div>
            @empty
                <div class="empty-state">
                    <p>Belum ada laporan masuk.</p>
                </div>
            @endforelse
        </div>

    </main>
</div>

<style>
    /* Styling Dasar Admin */
    .admin-screen { background-color: #F1F5F9; min-height: 100vh; display: flex; flex-direction: column; }
    .admin-header { background-color: #1E293B; padding: 20px 25px; color: white; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
    .admin-content { padding: 20px 25px; flex-grow: 1; overflow-y: auto; }

    /* Alert */
    .alert-success { background-color: #dcfce7; color: #166534; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem; border: 1px solid #bbf7d0; }

    /* Ticket Card */
    .ticket-list { display: flex; flex-direction: column; gap: 20px; padding-bottom: 50px; }
    
    .ticket-card {
        background: white; border-radius: 12px; padding: 20px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }

    /* Efek Pudar untuk yang Selesai */
    .resolved-ticket { opacity: 0.6; background-color: #f8fafc; border-color: #cbd5e1; }
    .resolved-ticket:hover { opacity: 1; } /* Tetap jelas saat di-hover */

    /* Header Kartu */
    .ticket-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px; }
    .ticket-meta { display: flex; flex-direction: column; }
    .ticket-id { font-size: 0.8rem; color: #94a3b8; font-weight: 700; }
    .ticket-date { font-size: 0.8rem; color: #64748b; }

    /* Badges */
    .status-badge { font-size: 0.75rem; padding: 4px 10px; border-radius: 20px; font-weight: 700; text-transform: uppercase; }
    .bg-yellow { background-color: #fef9c3; color: #a16207; }
    .bg-blue { background-color: #dbeafe; color: #1e40af; }
    .bg-green { background-color: #dcfce7; color: #15803d; }

    /* User Info */
    .user-row { display: flex; align-items: center; gap: 10px; margin-bottom: 12px; }
    .user-avatar-small { width: 35px; height: 35px; background-color: #cbd5e1; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; color: white; font-size: 0.9rem; }
    .user-details-text { display: flex; flex-direction: column; font-size: 0.9rem; color: #333; }
    .text-xs { font-size: 0.75rem; }
    .text-gray-500 { color: #6b7280; }

    /* Complaint Box */
    .complaint-box { background-color: #fff7ed; padding: 12px; border-radius: 8px; border-left: 4px solid #f97316; margin-bottom: 15px; }
    .complaint-cat { font-size: 0.75rem; font-weight: 700; color: #c2410c; text-transform: uppercase; margin-bottom: 4px; }
    .complaint-desc { font-size: 0.9rem; color: #431407; margin: 0; font-style: italic; line-height: 1.4; }

    /* Admin Action */
    .admin-action-area { background-color: #f8fafc; padding: 15px; border-radius: 8px; border: 1px solid #e2e8f0; }
    .form-group label { display: block; font-size: 0.8rem; font-weight: 700; color: #475569; margin-bottom: 5px; }
    .admin-input { width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.9rem; margin-bottom: 10px; font-family: sans-serif; resize: vertical; }
    
    .action-row { display: flex; justify-content: space-between; align-items: center; gap: 10px; }
    .status-select { flex-grow: 1; padding: 8px; border-radius: 6px; border: 1px solid #cbd5e1; font-size: 0.9rem; background-color: white; cursor: pointer; }
    .btn-save-mini { background-color: #1e293b; color: white; border: none; padding: 8px 15px; border-radius: 6px; font-weight: 700; cursor: pointer; font-size: 0.85rem; }
    .btn-save-mini:hover { background-color: #0f172a; }

    .resolved-info { margin-top: 10px; font-size: 0.75rem; color: #15803d; display: flex; align-items: center; gap: 5px; font-weight: 600; justify-content: flex-end; }
    
    .empty-state { text-align: center; color: #94a3b8; margin-top: 50px; font-style: italic; }

    /* Desktop Grid */
    @media (min-width: 768px) {
        .ticket-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
        }
    }
</style>
@endsection