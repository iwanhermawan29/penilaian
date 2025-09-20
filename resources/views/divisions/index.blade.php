{{-- resources/views/divisions/index.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Divisi') }}
        </h2>
    </x-slot>

    {{-- Tambahkan ini di dalam <div class="p-6 text-gray-900">, paling atas --}}


    <div class="py-12">


        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Pesan sukses --}}
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <form method="GET" action="{{ route('divisions.index') }}" class="mb-4 flex space-x-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari divisi..."
                    class="w-1/3 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" />
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">
                    Filter
                </button>
                <a href="{{ route('divisions.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded">
                    Reset
                </a>
            </form>

            {{-- Card putih --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{-- Tombol tambah --}}
                    <div class="flex justify-end mb-4">
                        <a href="{{ route('divisions.create') }}"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded">
                            + Tambah Divisi
                        </a>
                    </div>

                    {{-- Tabel --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        #</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Nama Divisi</th>
                                    <th
                                        class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($divisions as $i => $div)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $divisions->firstItem() + $i }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $div->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right">
                                            <a href="{{ route('divisions.edit', $div) }}"
                                                class="text-blue-600 hover:underline mr-2">Edit</a>
                                            <form action="{{ route('divisions.destroy', $div) }}" method="POST"
                                                class="inline"
                                                onsubmit="return confirm('Hapus divisi &quot;{{ $div->name }}&quot;?')">
                                                @csrf @method('DELETE')
                                                <button type="submit"
                                                    class="text-red-600 hover:underline">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-4 text-center text-gray-500">Belum ada data
                                            divisi.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="mt-4">
                        {{ $divisions->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
