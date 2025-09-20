<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Kompetensi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <form method="GET" action="{{ route('competencies.index') }}" class="mb-4 flex space-x-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kompetensi..."
                    class="w-1/3 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" />
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">
                    Filter
                </button>
                <a href="{{ route('competencies.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded">
                    Reset
                </a>
            </form>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-end mb-4">
                    <a href="{{ route('competencies.create') }}"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                        + Tambah Kompetensi
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Bobot</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategori
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($competencies as $i => $comp)
                                <tr>
                                    <td class="px-6 py-4">{{ $competencies->firstItem() + $i }}</td>
                                    <td class="px-6 py-4">{{ $comp->name }}</td>
                                    <td class="px-6 py-4">{{ $comp->weight }}</td>
                                    <td class="px-6 py-4">{{ $comp->category->name }}</td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('competencies.edit', $comp) }}"
                                            class="text-blue-600 hover:underline mr-2">Edit</a>
                                        <form action="{{ route('competencies.destroy', $comp) }}" method="POST"
                                            class="inline"
                                            onsubmit="return confirm('Hapus kompetensi “{{ $comp->name }}”?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                        Belum ada data kompetensi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $competencies->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
