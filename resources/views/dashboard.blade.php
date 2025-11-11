<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard IoT - Smart Fish Feeder') }}
        </h2>
    </x-slot>
    
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                
                {{-- Card 1: Suhu --}}
                <div class="card rounded-xl p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex items-center justify-between mb-4"><h2 class="text-sm font-medium text-gray-500 dark:text-gray-400 flex items-center"><i class="fas fa-thermometer-half text-red-400 mr-2"></i> TEMPERATURE</h2></div>
                    <p id="temperature" class="text-4xl font-bold dark:text-white mb-1">-- °C</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400"><i class="far fa-clock mr-1"></i> Updated: <span id="timestamp">--</span></p>
                </div>
                
                {{-- Card 2: Sisa Pakan --}}
                <div class="card rounded-xl p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex items-center justify-between mb-4"><h2 class="text-sm font-medium text-gray-500 dark:text-gray-400 flex items-center"><i class="fas fa-box text-yellow-400 mr-2"></i> SISA PAKAN</h2></div>
                    <p id="sisaPakan" class="text-4xl font-bold text-yellow-300 mb-1">-- %</p>
                    <p class="text-xs bg-yellow-900/30 text-yellow-400 px-2 py-1 rounded-full inline-block mt-1">Ideal > 30%</p>
                </div>
                
                {{-- Card 3: Status Device --}}
                <div class="card rounded-xl p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex items-center justify-between mb-4"><h2 class="text-sm font-medium text-gray-500 dark:text-gray-400 flex items-center"><i class="fas fa-plug text-green-400 mr-2"></i> DEVICE STATUS</h2></div>
                    <div class="flex items-center mb-1"><div class="w-2 h-2 bg-green-400 rounded-full mr-2 animate-pulse"></div><span class="text-xs text-green-400">Online</span></div>
                    <p class="text-xl font-bold dark:text-white">Orange Pi</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1"><i class="fas fa-code-branch mr-1"></i> Firmware: v2.1.8</p>
                </div>
            </section>

            <section class="mt-8">
                <button id="feedFishBtn" class="feed-button w-full py-4 rounded-xl text-white font-bold text-lg shadow-lg flex items-center justify-center"><i class="fas fa-utensils mr-3 text-xl"></i><span>FEED THE FISH</span></button>
                <p id="feedStatus" class="text-center mt-3 text-sm text-gray-500 dark:text-gray-400 hidden"><i class="fas fa-check-circle text-green-400 mr-1"></i>Feeding in progress...</p>
            </section>

            <div class="mt-10 pt-6 border-t border-gray-200 dark:border-gray-700/30 text-center text-xs text-gray-500 dark:text-gray-500">
                Crafted by <span class="font-semibold">Farrelino, Faisal, Naura</span>
            </div>

        </div>
    </div>


    {{-- 
    PENTING: Ini adalah JavaScript Anda.
    Saya memindahkannya dari file app/index.php lama Anda.
    
    PERUBAHAN UTAMA:
    1. Saya MENGHAPUS logika "Hamburger Menu" (sidebar, openMenuBtn), 
       karena kita sekarang menggunakan navigasi bawaan Breeze.
    2. Saya MENGUBAH URL fetch() dari '../api/read.php' menjadi
       rute API Laravel baru kita: '{{ url('/api/sensor/latest') }}'
    --}}
    @push('scripts')
    <script>
        async function fetchData() {
            try {
                const response = await fetch('{{ url('/api/sensor/latest') }}'); 
                
                if (!response.ok) throw new Error(`Gagal fetch data (Status: ${response.status})`);
                
                const data = await response.json();
                
                if (document.getElementById('temperature')) { document.getElementById('temperature').textContent = data.temperature ? `${data.temperature} °C` : '-- °C'; }
                if (document.getElementById('timestamp')) { document.getElementById('timestamp').textContent = data.timestamp || '--'; }
                if (document.getElementById('sisaPakan')) { document.getElementById('sisaPakan').textContent = data.sisaPakan ? `${data.sisaPakan} %` : '-- %'; }
            } catch (error) {
                console.error("Fetch Data Error:", error);
                // Tampilkan error di UI jika perlu
                if (document.getElementById('temperature')) { document.getElementById('temperature').textContent = 'Error'; }
                if (document.getElementById('sisaPakan')) { document.getElementById('sisaPakan').textContent = 'Error'; }

            }
        }
        setInterval(fetchData, 2000);
        window.onload = fetchData;
    </script>
    @endpush

</x-app-layout>