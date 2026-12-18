<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PT Kurir Terdepan - Solusi Logistik Cepat & Terpercaya</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-50 font-figtree">

    <nav class="bg-white py-4 shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                <span class="text-xl font-bold text-gray-900 tracking-tight">PT KURIR TERDEPAN</span>
            </div>
        </div>
    </nav>

    <section class="bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24 flex flex-col-reverse lg:flex-row items-center gap-12 lg:gap-20">
            
            <div class="flex-1 text-center lg:text-left z-10">
                <h1 class="text-4xl lg:text-6xl font-extrabold text-gray-900 leading-tight mb-6">
                    Solusi Pengiriman <br class="hidden lg:block">
                    <span class="text-blue-600 relative">
                        Cepat & Terpercaya
                        <svg class="absolute -bottom-2 left-0 w-full h-3 text-blue-200 -z-10" viewBox="0 0 200 15" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path d="M2.5 7.5C15 2.5 45 2.5 60 7.5C75 12.5 105 12.5 120 7.5C135 2.5 165 2.5 180 7.5C195 12.5 205 7.5 205 7.5" stroke="currentColor" stroke-width="5" stroke-linecap="round"/></svg>
                    </span>
                </h1>
                <p class="text-lg text-gray-600 mb-8 leading-relaxed max-w-2xl">
                    Sistem informasi manajemen logistik terpadu untuk memonitoring pergerakan paket masuk dan keluar secara real-time, akurat, dan efisien.
                </p>
                
                <div>
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="inline-flex items-center px-8 py-4 bg-blue-600 text-white font-bold text-lg rounded-full shadow-lg hover:bg-blue-700 transition transform hover:-translate-y-1 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                Ke Dashboard
                                <svg class="w-5 h-5 ml-2 -mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center px-8 py-4 bg-blue-600 text-white font-bold text-lg rounded-full shadow-lg hover:bg-blue-700 transition transform hover:-translate-y-1 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                Masuk ke Sistem
                                <svg class="w-5 h-5 ml-2 -mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                            </a>
                        @endauth
                    @endif
                </div>
            </div>
            
            <div class="flex-1 flex flex-col items-center justify-center p-6 lg:p-0 relative">
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[120%] h-[120%] bg-blue-50 rounded-full blur-3xl -z-10 opacity-70"></div>

                <div class="relative w-full max-w-md aspect-square bg-gradient-to-br from-blue-100 to-blue-50 rounded-full flex items-center justify-center p-10 overflow-hidden shadow-2xl ring-8 ring-blue-50/50">
                    
                    <svg class="w-full h-full text-blue-600 drop-shadow-[0_10px_15px_rgba(37,99,235,0.3)] z-10 relative transform hover:scale-105 transition duration-500" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1 6a3 3 0 013-3h10a3 3 0 013 3v1h1a3 3 0 013 3v5a1 1 0 01-1 1h-2.2a3.001 3.001 0 01-5.6 0H8.8a3.001 3.001 0 01-5.6 0H1V6z" class="opacity-90"/>
                        <path d="M7 17a2 2 0 100-4 2 2 0 000 4zm10 0a2 2 0 100-4 2 2 0 000 4z"/>
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M17 6H4v6h13V6zM6 8h9v2H6V8z" fill="white" class="opacity-40"/>
                    </svg>

                    <div class="absolute inset-0 bg-gradient-to-tr from-transparent via-white/30 to-transparent opacity-70 rounded-full pointer-events-none"></div>
                </div>
                <p class="mt-8 text-blue-800 font-extrabold text-2xl tracking-[0.2em] uppercase drop-shadow-sm">PT Kurir Terdepan</p>
            </div>

        </div>
    </section>

    <section class="py-20 bg-gray-50 relative overflow-hidden">
        <svg class="absolute top-0 left-0 text-gray-100 w-64 h-64 -translate-x-1/2 -translate-y-1/2" fill="currentColor" viewBox="0 0 100 100"><circle cx="50" cy="50" r="50"/></svg>
        <svg class="absolute bottom-0 right-0 text-gray-100 w-96 h-96 translate-x-1/3 translate-y-1/3" fill="currentColor" viewBox="0 0 100 100"><circle cx="50" cy="50" r="50"/></svg>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900">Keunggulan Sistem Kami</h2>
                <p class="mt-4 text-lg text-gray-600 max-w-2xl mx-auto">Dirancang khusus untuk meningkatkan efisiensi dan kontrol operasional logistik Anda.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div class="bg-white p-8 rounded-2xl shadow-[0_4px_20px_rgba(0,0,0,0.05)] hover:shadow-[0_4px_25px_rgba(37,99,235,0.15)] transition group text-left flex items-start gap-5 border border-gray-100">
                    <div class="bg-blue-100 p-4 rounded-xl text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-blue-600 transition">Input Data Cepat</h3>
                        <p class="text-gray-600 leading-relaxed">Formulir input paket yang optimal memudahkan karyawan memasukkan data masuk dan keluar dalam hitungan detik.</p>
                    </div>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow-[0_4px_20px_rgba(0,0,0,0.05)] hover:shadow-[0_4px_25px_rgba(37,99,235,0.15)] transition group text-left flex items-start gap-5 border border-gray-100">
                    <div class="bg-blue-100 p-4 rounded-xl text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-blue-600 transition">Dashboard Real-time</h3>
                        <p class="text-gray-600 leading-relaxed">Pantau statistik dan pergerakan paket harian secara visual melalui dashboard interaktif yang selalu up-to-date.</p>
                    </div>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow-[0_4px_20px_rgba(0,0,0,0.05)] hover:shadow-[0_4px_25px_rgba(37,99,235,0.15)] transition group text-left flex items-start gap-5 border border-gray-100">
                    <div class="bg-blue-100 p-4 rounded-xl text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-blue-600 transition">Akses Terproteksi</h3>
                        <p class="text-gray-600 leading-relaxed">Pemisahan hak akses yang ketat antara Administrator dan Karyawan operasional untuk menjaga keamanan data.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-gray-900 py-10 text-center">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col items-center">
            <div class="flex items-center gap-2 mb-4">
                <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                <span class="text-lg font-bold text-white tracking-tight">PT KURIR TERDEPAN</span>
            </div>
            <p class="text-gray-400 text-sm">&copy; {{ date('Y') }} PT Kurir Terdepan. Hak Cipta Dilindungi Undang-Undang.</p>
        </div>
    </footer>

</body>
</html>