<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">{{ __('Laporan Penilaian Kinerja') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Filter Periode --}}
            <form method="GET" action="{{ route('performance-ratings.report') }}" class="mb-6 flex space-x-2">
                <div>
                    <label class="block text-sm font-medium">Dari Tanggal</label>
                    <input type="date" name="start_date" value="{{ request('start_date') }}"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium">Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ request('end_date') }}"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Filter</button>
                </div>
                <div class="flex items-end">
                    <a href="{{ route('performance-ratings.report-print', request()->only(['start_date', 'end_date'])) }}"
                        target="_blank" class="bg-gray-800 text-white px-4 py-2 rounded">
                        Print PDF
                    </a>
                </div>
            </form>

            @if ($ratings->isEmpty())
                <p class="text-gray-600">Tidak ada data penilaian.</p>
            @else
                <div class="overflow-x-auto bg-white shadow-sm sm:rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Karyawan
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Skor</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dinilai Oleh
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($ratings as $i => $r)
                                <tr>
                                    <td class="px-6 py-4">{{ $ratings->firstItem() + $i }}</td>
                                    <td class="px-6 py-4">{{ $r->employee->name }}</td>
                                    <td class="px-6 py-4">{{ \Carbon\Carbon::parse($r->rated_at)->format('d-m-Y') }}
                                    </td>
                                    <td class="px-6 py-4">{{ $r->overall_score }}</td>
                                    <td class="px-6 py-4">{{ $r->rater->name }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $ratings->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
