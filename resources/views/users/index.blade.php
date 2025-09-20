<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">{{ __('Manajemen User') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <form method="GET" action="{{ route('users.index') }}" class="mb-4 flex space-x-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari user..."
                    class="w-1/3 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" />
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">
                    Filter
                </button>
                <a href="{{ route('users.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded">
                    Reset
                </a>
            </form>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-end mb-4">
                    <a href="{{ route('users.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">
                        + Tambah User
                    </a>
                </div>

                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3">#</th>
                            <th class="px-6 py-3">Nama</th>
                            <th class="px-6 py-3">Email</th>
                            <th class="px-6 py-3">Role</th>
                            <th class="px-6 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($users as $i => $u)
                            <tr>
                                <td class="px-6 py-4">{{ $users->firstItem() + $i }}</td>
                                <td class="px-6 py-4">{{ $u->name }}</td>
                                <td class="px-6 py-4">{{ $u->email }}</td>
                                <td class="px-6 py-4">{{ $u->role->name }}</td>
                                <td class="px-6 py-4 space-x-2">
                                    <a href="{{ route('users.edit', $u) }}"
                                        class="text-green-600 hover:underline">Edit</a>
                                    <form action="{{ route('users.destroy', $u) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Hapus user?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Del</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-4">{{ $users->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
