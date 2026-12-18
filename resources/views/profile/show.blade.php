<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profil Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8 text-gray-900 flex flex-col md:flex-row items-center md:items-start gap-8">
                    
                    <div class="flex-shrink-0">
                        <div class="h-32 w-32 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 text-5xl font-bold border-4 border-blue-200">
                            {{ substr($user->nama_lengkap, 0, 1) }}
                        </div>
                        <p class="text-center mt-4 text-sm text-gray-500">Bergabung sejak:<br> {{ $user->created_at->format('d M Y') }}</p>
                    </div>

                    <div class="flex-1 w-full">
                        <h3 class="text-2xl font-bold text-gray-800 border-b pb-2 mb-4">Informasi Akun</h3>
                        
                        <div class="grid grid-cols-1 gap-4">
                            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                                <label class="block text-xs text-gray-500 uppercase font-bold mb-1">Username</label>
                                <div class="text-lg font-medium text-gray-900">{{ $user->username }}</div>
                            </div>

                            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                                <label class="block text-xs text-gray-500 uppercase font-bold mb-1">Nama Lengkap</label>
                                <div class="text-lg font-medium text-gray-900">{{ $user->nama_lengkap }}</div>
                            </div>

                            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                                <label class="block text-xs text-gray-500 uppercase font-bold mb-1">Jabatan / Role</label>
                                <div class="text-lg font-medium text-gray-900 capitalize flex items-center gap-2">
                                    @if($user->role == 'admin')
                                        <svg class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                                        Administrator
                                    @else
                                        <svg class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                        Karyawan / Staff
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 p-4 bg-yellow-50 border-l-4 border-yellow-400 text-yellow-800 text-sm">
                            <p><strong>Catatan:</strong> Jika terdapat kesalahan data atau ingin mengubah password, silakan hubungi Administrator.</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>