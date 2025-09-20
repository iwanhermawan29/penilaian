@php
    use App\Models\Division;
    use App\Models\Category;
    use App\Models\Competency;
    use App\Models\Employee;
    use App\Models\PerformanceRating;

    // Hitung data summary
    $divisionsCount = Division::count();
    $categoriesCount = Category::count();
    $competenciesCount = Competency::count();
    $employeesCount = Employee::count();
    $pendingRatings = PerformanceRating::where('approve_direktur', false)->count();

    // Data chart: jumlah karyawan per divisi
    $divisions = Division::withCount('employees')->get();
    $chartLabels = $divisions->pluck('name');
    $chartData = $divisions->pluck('employees_count');
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard HRD') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Summary Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white shadow rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-700">{{ __('Divisi') }}</h3>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $divisionsCount }}</p>
                </div>
                <div class="bg-white shadow rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-700">{{ __('Kategori') }}</h3>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $categoriesCount }}</p>
                </div>
                <div class="bg-white shadow rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-700">{{ __('Kompetensi') }}</h3>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $competenciesCount }}</p>
                </div>
                <div class="bg-white shadow rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-700">{{ __('Karyawan') }}</h3>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $employeesCount }}</p>
                </div>
                <div class="bg-white shadow rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-700">{{ __('Penilaian Pending') }}</h3>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $pendingRatings }}</p>
                </div>
            </div>

            <!-- Chart Karyawan per Divisi -->
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-700 mb-4">{{ __('Karyawan per Divisi') }}</h3>
                <canvas id="divisionChart" height="150"></canvas>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const ctx = document.getElementById('divisionChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($chartLabels) !!},
                    datasets: [{
                        label: 'Jumlah Karyawan',
                        data: {!! json_encode($chartData) !!},
                        borderWidth: 1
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
