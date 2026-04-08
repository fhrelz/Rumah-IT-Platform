@extends('layouts.app')

@section('content')
<div class="screen" style="background-color: #eef4fc;">
    
    <div style="text-align: center; padding: 25px 20px; background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.03); position: sticky; top: 0; z-index: 10;">
        <h2 style="font-size: 1.2rem; font-weight: 700; color: #333; margin: 0;">Papan Peringkat</h2>
    </div>

    <main class="home-content" style="padding: 20px; padding-bottom: 100px;">
        
        <!-- Top 3 Podium (Responsive Flex) -->
        <div style="display: flex; justify-content: center; align-items: flex-end; gap: 15px; margin-bottom: 30px; min-height: 180px;">
            
            <!-- Juara 2 -->
            <div style="text-align: center; width: 30%;">
                <div style="position: relative; width: 70px; height: 70px; margin: 0 auto 8px;">
                     <div style="width: 100%; height: 100%; background-color: #9ca3af; border-radius: 50%; border: 3px solid #fbbf24; overflow: hidden; display: flex; justify-content: center; align-items: center;">
                         <span style="color: white; font-size: 2rem;">👤</span>
                     </div>
                     <div style="position: absolute; bottom: -10px; left: 50%; transform: translateX(-50%); background-color: #fbbf24; color: white; width: 24px; height: 24px; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-weight: bold; font-size: 0.8rem; border: 2px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">2</div>
                </div>
                <div style="font-weight: 600; font-size: 0.85rem; color: #333; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">User 10</div>
                <div style="font-size: 0.7rem; color: #f59e0b; font-weight: 600;">9324 XP</div>
            </div>

            <!-- Juara 1 -->
            <div style="text-align: center; width: 35%; padding-bottom: 15px;">
                <div style="position: relative; width: 90px; height: 90px; margin: 0 auto 8px;">
                    <div style="position: absolute; top: -28px; left: 50%; transform: translateX(-50%); font-size: 2.5rem; filter: drop-shadow(0 2px 2px rgba(0,0,0,0.2));">👑</div>
                     <div style="width: 100%; height: 100%; background-color: #fcd34d; border-radius: 50%; border: 4px solid #f59e0b; overflow: hidden; display: flex; justify-content: center; align-items: center;">
                         <span style="color: white; font-size: 2.5rem;">👤</span>
                     </div>
                     <div style="position: absolute; bottom: -12px; left: 50%; transform: translateX(-50%); background-color: #f59e0b; color: white; width: 28px; height: 28px; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-weight: bold; font-size: 0.9rem; border: 2px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">1</div>
                </div>
                <div style="font-weight: 700; font-size: 1rem; color: #333; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">User 6</div>
                <div style="font-size: 0.8rem; color: #f59e0b; font-weight: 700;">99999 XP</div>
            </div>

            <!-- Juara 3 -->
            <div style="text-align: center; width: 30%;">
                <div style="position: relative; width: 70px; height: 70px; margin: 0 auto 8px;">
                     <div style="width: 100%; height: 100%; background-color: #d1d5db; border-radius: 50%; border: 3px solid #fbbf24; overflow: hidden; display: flex; justify-content: center; align-items: center;">
                         <span style="color: white; font-size: 2rem;">👤</span>
                     </div>
                     <div style="position: absolute; bottom: -10px; left: 50%; transform: translateX(-50%); background-color: #fbbf24; color: white; width: 24px; height: 24px; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-weight: bold; font-size: 0.8rem; border: 2px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">3</div>
                </div>
                <div style="font-weight: 600; font-size: 0.85rem; color: #333; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">User 2</div>
                <div style="font-size: 0.7rem; color: #f59e0b; font-weight: 600;">5684 XP</div>
            </div>
        </div>

        <!-- Maintenance Notice -->
        <div style="background-color: #fffbeb; color: #b45309; padding: 12px; text-align: center; border-radius: 10px; margin-bottom: 20px; font-size: 0.85rem; border: 1px solid #fde68a; display: flex; align-items: center; justify-content: center; gap: 8px;">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 20px; height: 20px;">
              <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.013a4.559 4.559 0 005.631-5.631 4.55 4.55 0 00-.013-1.743.898.898 0 00-1.14-.622 4.96 4.96 0 01-2.956 1.384 5.001 5.001 0 01-1.384-2.956.897.897 0 00-.622-1.14 4.56 4.56 0 00-5.631 5.631 4.558 4.558 0 00.013 1.743.898.898 0 001.14.622z" />
            </svg>
            Halaman perhitungan poin sedang maintenance
        </div>

        <!-- List Peringkat 4 dst -->
        <div class="leaderboard-list" style="display: flex; flex-direction: column; gap: 10px;">
            @for ($i = 4; $i <= 8; $i++)
            <div style="background-color: white; border-radius: 12px; padding: 12px 15px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 2px 5px rgba(0,0,0,0.02);">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <span style="font-weight: 700; font-size: 1rem; color: #6b7280; width: 20px; text-align: center;">{{ $i }}</span>
                    <div style="width: 36px; height: 36px; background-color: #e5e7eb; border-radius: 50%; display: flex; justify-content: center; align-items: center; color: #6b7280;">👤</div>
                    <span style="font-weight: 600; color: #333; font-size: 0.95rem;">User {{ rand(10, 99) }}</span>
                </div>
                <div style="font-weight: 700; color: #6b7280; font-size: 0.9rem;">{{ rand(1000, 5000) }} XP</div>
            </div>
            @endfor
        </div>

    </main>

    <!-- Navigasi Bawah -->
    @include('layouts.navigation')
</div>
@endsection