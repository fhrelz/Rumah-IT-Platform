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
            <h2 style="margin: 0; font-size: 1rem; font-weight: 700;">MONITORING PENGGUNA</h2>
        </div>
    </header>

    <main class="admin-content">
        
        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- BAGIAN 1: PENGGUNA AKTIF -->
        <div class="section-container">
            <div class="section-header">
                <h3 class="section-title text-blue">Daftar Pengguna Aktif</h3>
                <span class="count-badge bg-blue">{{ $activeUsers->count() }} Pengguna</span>
            </div>

            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Nama / Email</th>
                            <th>Tgl Gabung</th>
                            <th>Materi Selesai</th>
                            <th>Terakhir Login</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($activeUsers as $user)
                        <tr>
                            <td>
                                <div class="user-cell">
                                    <div class="u-avatar">{{ substr($user->name, 0, 1) }}</div>
                                    <div class="u-info">
                                        <span class="u-name">{{ $user->name }}</span>
                                        <span class="u-email">{{ $user->email }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $user->created_at->format('d M Y') }}</td>
                            <td>
                                <span class="badge-pill">{{ $user->materials_completed }} Materi</span>
                            </td>
                            <td>
                                <!-- Menggunakan updated_at sebagai proxy 'Terakhir Aktif' -->
                                {{ $user->updated_at->diffForHumans() }}
                            </td>
                            <td>
                                <button class="btn-delete" onclick="confirmDelete({{ $user->id }}, '{{ $user->name }}')">
                                    Hapus Akun
                                </button>
                                <!-- Form Delete Hidden -->
                                <form id="delete-form-{{ $user->id }}" action="{{ route('admin.user.delete', $user->id) }}" method="POST" style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: #94a3b8; padding: 20px;">Tidak ada pengguna aktif selain Admin.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <hr style="border: 0; border-top: 1px dashed #cbd5e1; margin: 40px 0;">

        <!-- BAGIAN 2: RIWAYAT DIHAPUS -->
        <div class="section-container history-container">
            <div class="section-header">
                <h3 class="section-title text-gray">Riwayat Akun Dihapus</h3>
                <span class="count-badge bg-gray">{{ $deletedUsers->count() }} Arsip</span>
            </div>

            <div class="table-responsive">
                <table class="admin-table history-table">
                    <thead>
                        <tr>
                            <th>Nama Akun</th>
                            <th>Email (Bisa Dipakai Lagi)</th>
                            <th>Poin Terakhir</th>
                            <th>Dihapus Pada</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($deletedUsers as $archive)
                        <tr>
                            <td>{{ $archive->name }}</td>
                            <td style="font-family: monospace;">{{ $archive->email }}</td>
                            <td>{{ $archive->points }} XP</td>
                            <td>{{ $archive->deleted_at_timestamp->format('d M Y, H:i') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" style="text-align: center; color: #94a3b8; padding: 20px;">Belum ada riwayat penghapusan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</div>

<!-- Script Konfirmasi -->
<script>
    function confirmDelete(userId, userName) {
        if(confirm("PERINGATAN!\n\nAnda yakin ingin menghapus akun '" + userName + "'?\nData akan dihapus permanen dari sistem login, namun akan tersimpan di arsip riwayat admin.\n\nPengguna harus mendaftar ulang untuk masuk kembali.")) {
            document.getElementById('delete-form-' + userId).submit();
        }
    }
</script>

<style>
    /* Layout Admin (Sama seperti sebelumnya) */
    .admin-screen { background-color: #F1F5F9; min-height: 100vh; display: flex; flex-direction: column; }
    .admin-header { background-color: #1E293B; padding: 20px 25px; color: white; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
    .admin-content { padding: 25px; flex-grow: 1; overflow-y: auto; }
    .alert-success { background-color: #dcfce7; color: #166534; padding: 12px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #bbf7d0; font-weight: 600; }

    /* Section Styles */
    .section-container { background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.02); border: 1px solid #e2e8f0; }
    .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
    .section-title { margin: 0; font-size: 1.1rem; font-weight: 800; }
    
    .text-blue { color: #1E293B; }
    .text-gray { color: #64748B; }
    .bg-blue { background-color: #DBEAFE; color: #1E40AF; }
    .bg-gray { background-color: #F1F5F9; color: #475569; }

    .count-badge { font-size: 0.75rem; padding: 4px 10px; border-radius: 20px; font-weight: 700; }

    /* Table Styles */
    .table-responsive { overflow-x: auto; }
    .admin-table { width: 100%; border-collapse: collapse; min-width: 600px; }
    .admin-table th { text-align: left; padding: 12px; font-size: 0.8rem; color: #64748B; border-bottom: 2px solid #F1F5F9; text-transform: uppercase; letter-spacing: 0.5px; }
    .admin-table td { padding: 12px; border-bottom: 1px solid #F1F5F9; font-size: 0.9rem; color: #334155; vertical-align: middle; }
    .admin-table tr:last-child td { border-bottom: none; }

    /* User Cell Info */
    .user-cell { display: flex; align-items: center; gap: 10px; }
    .u-avatar { width: 35px; height: 35px; background-color: #3B82F6; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.9rem; }
    .u-info { display: flex; flex-direction: column; }
    .u-name { font-weight: 700; color: #1E293B; font-size: 0.9rem; }
    .u-email { font-size: 0.75rem; color: #64748B; }

    .badge-pill { background-color: #F0F9FF; color: #0369A1; padding: 4px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; border: 1px solid #BAE6FD; }

    /* Delete Button */
    .btn-delete { background-color: #FEE2E2; color: #991B1B; border: 1px solid #FECACA; padding: 6px 12px; border-radius: 6px; font-size: 0.8rem; font-weight: 700; cursor: pointer; transition: all 0.2s; }
    .btn-delete:hover { background-color: #EF4444; color: white; border-color: #EF4444; }

    /* History Table Specifics */
    .history-container { background-color: #F8FAFC; border: 1px dashed #CBD5E1; }
    .history-table th { background-color: transparent; }
    .history-table td { color: #64748B; }
</style>
@endsection