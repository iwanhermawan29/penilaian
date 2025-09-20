<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">{{ __('Approval Direktur') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if ($pending->isEmpty())
                <p class="text-gray-600">Tidak ada penilaian yang menunggu approval.</p>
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
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($pending as $i => $r)
                                <tr>
                                    <td class="px-6 py-4">{{ $pending->firstItem() + $i }}</td>
                                    <td class="px-6 py-4">{{ $r->employee->name }}</td>
                                    <td class="px-6 py-4">{{ \Carbon\Carbon::parse($r->rated_at)->format('d-m-Y') }}
                                    </td>
                                    <td class="px-6 py-4">{{ $r->overall_score }}</td>
                                    <td class="px-6 py-4 text-right">
                                        <form action="{{ route('performance-ratings.approve', $r) }}" method="POST"
                                            onsubmit="return confirm('Approve penilaian ini?')">
                                            @csrf @method('PATCH')
                                            <button type="submit"
                                                class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded">
                                                {{ __('Approve') }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $pending->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
