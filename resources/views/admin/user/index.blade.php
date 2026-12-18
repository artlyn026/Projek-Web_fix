<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Data User') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <a href="{{ route('user.create') }}" class="bg-blue-600 hover:bg-blue-800 text-white font-bold py-2 px-4 rounded mb-4 inline-block">
                        + Tambah User Baru
                    </a>

                    <div class="overflow-x-auto">
                        <table class="min-w-full border-collapse border border-gray-200 mt-2">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="border border-gray-300 px-4 py-2 text-left text-sm font-semibold text-gray-600">No</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left text-sm font-semibold text-gray-600">Nama Lengkap</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left text-sm font-semibold text-gray-600">Username</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left text-sm font-semibold text-gray-600">Role</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left text-sm font-semibold text-gray-600">Status</th>
                                    <th class="border border-gray-300 px-4 py-2 text-center text-sm font-semibold text-gray-600">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $key => $u)
                                <tr class="hover:bg-gray-50">
                                    <td class="border border-gray-300 px-4 py-2">{{ $key + 1 }}</td>
                                    <td class="border border-gray-300 px-4 py-2">{{ $u->nama_lengkap }}</td>
                                    <td class="border border-gray-300 px-4 py-2 font-mono text-sm">{{ $u->username }}</td>
                                    <td class="border border-gray-300 px-4 py-2">
                                        <span class="px-2 py-1 text-xs font-bold rounded {{ $u->role == 'admin' ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                            {{ ucfirst($u->role) }}
                                        </span>
                                    </td>
                                    <td class="border border-gray-300 px-4 py-2">
                                        <span class="px-2 py-1 text-xs font-bold rounded {{ $u->status == 'aktif' ? 'bg-blue-100 text-blue-800' : 'bg-gray-200 text-gray-800' }}">
                                            {{ ucfirst($u->status) }}
                                        </span>
                                    </td>
                                    <td class="border border-gray-300 px-4 py-2 text-center">
                                        
                                        <a href="{{ route('user.edit', $u->user_id) }}" class="text-yellow-600 hover:text-yellow-900 font-bold mr-2">Edit</a>

                                        <form action="{{ route('user.destroy', $u->user_id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 font-bold">Hapus</button>
                                        </form>

                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>