<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">{{ __('Daftar Penilaian Kinerja') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-end mb-4">
                    @if (Auth::user()->isRole('HRD'))
                        <a href="{{ route('performance-ratings.create') }}"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                            + Tambah Penilaian
                        </a>
                    @endif
                </div>

                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3">#</th>
                            <th class="px-6 py-3">Karyawan</th>
                            <th class="px-6 py-3">Tanggal</th>
                            <th class="px-6 py-3">Skor</th>
                            <th class="px-6 py-3">Dinilai Oleh</th>
                            <th class="px-6 py-3">Status Direktur</th>
                            <th class="px-6 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($ratings as $i => $r)
                            <tr>
                                <td class="px-6 py-4">{{ $ratings->firstItem() + $i }}</td>
                                <td class="px-6 py-4">{{ $r->employee->name }}</td>
                                <td class="px-6 py-4">
                                    {{ \Carbon\Carbon::parse($r->rated_at)->format('d-m-Y') }}
                                </td>
                                <td class="px-6 py-4">{{ $r->overall_score }}</td>
                                <td class="px-6 py-4">{{ $r->rater->name }}</td>
                                <td class="px-6 py-4">
                                    @if ($r->approve_direktur)
                                        <span class="text-green-600 font-semibold">Approved</span>
                                    @else
                                        <span class="text-red-600">Pending</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 space-x-2">
                                    <a href="{{ route('performance-ratings.show', $r) }}"
                                        class="text-blue-600 hover:underline">View</a>
                                    @if (Auth::user()->isRole('HRD'))
                                        <a href="{{ route('performance-ratings.edit', $r) }}"
                                            class="text-green-600 hover:underline">Edit</a>
                                        <form action="{{ route('performance-ratings.destroy', $r) }}" method="POST"
                                            class="inline" onsubmit="return confirm('Hapus?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Del</button>
                                        </form>
                                    @endif
                                    @if ($r->approve_direktur)
                                        <a href="{{ route('performance-ratings.print', $r) }}"
                                            class="text-grey-600 hover:underline">
                                            Print
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-4">{{ $ratings->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
