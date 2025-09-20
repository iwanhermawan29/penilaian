@php
    use App\Models\PerformanceRating;
    use Illuminate\Support\Facades\Auth;
    use Carbon\Carbon;

    // Hitung jumlah pending approval
    $pendingCount = PerformanceRating::where('approve_direktur', false)->count();

    // Data chart: dapatkan 7 hari terakhir jumlah yang diapprove per hari
    $labels = [];
    $data = [];
    for ($i = 6; $i >= 0; $i--) {
        $date = Carbon::today()->subDays($i)->toDateString();
        $labels[] = Carbon::parse($date)->format('d M');
        $count = PerformanceRating::where('approve_direktur', true)->whereDate('rated_at', $date)->count();
        $data[] = $count;
    }
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Direktur') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Card Pending Approval -->
            <div class="bg-white shadow-sm sm:rounded-lg p-6 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-medium text-gray-700">{{ __('Pending Approval') }}</h3>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $pendingCount }}</p>
                </div>
                <a href="{{ route('performance-ratings.approve-list') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                    {{ __('Lihat Detail') }}
                </a>
            </div>

            <!-- Grafik Penilaian per Hari -->
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-700 mb-4">{{ __('Penilaian Approved 7 Hari Terakhir') }}</h3>
                <canvas id="approvalChart" height="100"></canvas>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const ctx = document.getElementById('approvalChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($labels) !!},
                    datasets: [{
                        label: 'Jumlah Approved',
                        data: {!! json_encode($data) !!},
                        fill: false,
                        borderWidth: 2
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        </script>
    @endpush
</x-app-layout>
