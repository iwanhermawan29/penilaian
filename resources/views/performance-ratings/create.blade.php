<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">{{ __('Tambah/Edit Penilaian') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form
                    action="{{ route($isEdit ? 'performance-ratings.update' : 'performance-ratings.store', $isEdit ? $performanceRating : null) }}"
                    method="POST">
                    @csrf
                    @if ($isEdit)
                        @method('PATCH')
                    @endif

                    {{-- Pilih Karyawan --}}
                    <div class="mb-4">
                        <label for="employee_id" class="block text-sm">Karyawan</label>
                        <select name="employee_id" id="employee_id" required class="w-full border-gray-300 rounded">
                            <option value="">— Pilih —</option>
                            @foreach ($employees as $emp)
                                <option value="{{ $emp->id }}"
                                    {{ old('employee_id', $isEdit ? $performanceRating->employee_id : null) == $emp->id ? 'selected' : '' }}>
                                    {{ $emp->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('employee_id')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Tanggal Penilaian --}}
                    <div class="mb-4">
                        <label for="rated_at" class="block text-sm">Tanggal</label>
                        <input type="date" name="rated_at" id="rated_at"
                            value="{{ old('rated_at', $isEdit ? $performanceRating->rated_at->toDateString() : null) }}"
                            required class="w-full border-gray-300 rounded">
                        @error('rated_at')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Input skor per kompetensi --}}
                    <div class="mb-4">
                        <h3 class="font-medium mb-2">Skor Kompetensi</h3>
                        @foreach ($competencies as $comp)
                            <div class="flex justify-between mb-2">
                                <span>{{ $comp->name }} (bobot: {{ $comp->weight }})</span>
                                <input type="number" name="competencies[{{ $comp->id }}]" min="0"
                                    max="100" step="1"
                                    value="{{ old("competencies.{$comp->id}", $isEdit ? $performanceRating->competencies->find($comp->id)?->pivot->score : 0) }}"
                                    class="w-20 border-gray-300 rounded text-right">
                            </div>
                        @endforeach
                        @error('competencies')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Catatan --}}
                    <div class="mb-4">
                        <label for="notes" class="block text-sm">Catatan</label>
                        <textarea name="notes" id="notes" rows="3" class="w-full border-gray-300 rounded">{{ old('notes', $isEdit ? $performanceRating->notes : '') }}</textarea>
                    </div>

                    <div class="flex items-center">
                        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">
                            {{ $isEdit ? 'Update' : 'Simpan' }}
                        </button>
                        <a href="{{ route('performance-ratings.index') }}"
                            class="ml-4 text-gray-600 hover:underline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
