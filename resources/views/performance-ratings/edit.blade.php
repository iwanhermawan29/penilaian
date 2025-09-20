<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">{{ __('Edit Penilaian Kinerja') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('performance-ratings.update', $performanceRating) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    {{-- Pilih Karyawan --}}
                    <div class="mb-4">
                        <label for="employee_id" class="block text-sm font-medium text-gray-700">Karyawan</label>
                        <select name="employee_id" id="employee_id"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            <option value="">— Pilih Karyawan —</option>
                            @foreach ($employees as $emp)
                                <option value="{{ $emp->id }}"
                                    {{ old('employee_id', $performanceRating->employee_id) == $emp->id ? 'selected' : '' }}>
                                    {{ $emp->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('employee_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Tanggal Penilaian --}}
                    <div class="mb-4">
                        <label for="rated_at" class="block text-sm font-medium text-gray-700">Tanggal Penilaian</label>
                        <input type="date" name="rated_at" id="rated_at"
                            value="{{ old('rated_at', \Carbon\Carbon::parse($performanceRating->rated_at)->toDateString()) }}"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                        @error('rated_at')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Skor Kompetensi --}}
                    <div class="mb-4">
                        <h3 class="font-medium text-gray-900 mb-2">Skor Kompetensi</h3>
                        @foreach ($competencies as $comp)
                            <div class="flex justify-between items-center mb-2">
                                <span>{{ $comp->name }} (bobot: {{ $comp->weight }})</span>
                                <input type="number" name="competencies[{{ $comp->id }}]" min="0"
                                    max="100" step="1"
                                    value="{{ old("competencies.{$comp->id}", $performanceRating->competencies->find($comp->id)?->pivot->score) }}"
                                    class="w-20 border-gray-300 rounded-md shadow-sm text-right">
                            </div>
                        @endforeach
                        @error('competencies')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Catatan --}}
                    <div class="mb-4">
                        <label for="notes" class="block text-sm font-medium text-gray-700">Catatan</label>
                        <textarea name="notes" id="notes" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('notes', $performanceRating->notes) }}</textarea>
                    </div>

                    <div class="flex items-center">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
                            Update
                        </button>
                        <a href="{{ route('performance-ratings.index') }}" class="ml-4 text-gray-600 hover:underline">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
