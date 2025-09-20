  @php
      use Carbon\Carbon;
  @endphp
  <x-app-layout>
      <x-slot name="header">
          <h2 class="font-semibold text-xl">{{ __('Detail Penilaian') }}</h2>
      </x-slot>

      <div class="py-12">
          <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
              <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                  <p><strong>Karyawan:</strong> {{ $performanceRating->employee->name }}</p>
                  <p><strong>Tanggal:</strong> {{ Carbon::parse($performanceRating->rated_at)->format('d-m-Y') }}</p>
                  <p><strong>Dinilai Oleh:</strong> {{ $performanceRating->rater->name }}</p>
                  <p><strong>Skor Rata-rata:</strong> {{ $performanceRating->overall_score }}</p>
                  <p><strong>Catatan:</strong><br>{{ $performanceRating->notes }}</p>

                  <hr>

                  <h3 class="font-semibold">Detail Skor Kompetensi</h3>
                  <table class="min-w-full divide-y divide-gray-200">
                      <thead class="bg-gray-50">
                          <tr>
                              <th class="px-4 py-2">Kompetensi</th>
                              <th class="px-4 py-2">Bobot</th>
                              <th class="px-4 py-2">Skor</th>
                          </tr>
                      </thead>
                      <tbody class="bg-white divide-y divide-gray-200">
                          @foreach ($performanceRating->competencies as $comp)
                              <tr>
                                  <td class="px-4 py-2">{{ $comp->name }}</td>
                                  <td class="px-4 py-2">{{ $comp->weight }}</td>
                                  <td class="px-4 py-2">{{ $comp->pivot->score }}</td>
                              </tr>
                          @endforeach
                      </tbody>
                  </table>

                  @can('director') {{-- atau Auth::user()->isRole('Direktur') --}}
                      @if (!$performanceRating->approve_direktur)
                          <form action="{{ route('performance-ratings.approve', $performanceRating) }}" method="POST">
                              @csrf @method('PATCH')
                              <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded">
                                  Approve
                              </button>
                          </form>
                      @else
                          <span class="text-green-700 font-semibold">Approved by Direktur</span>
                      @endif
                  @endcan


                  <div class="mt-4">
                      <a href="{{ route('performance-ratings.index') }}"
                          class="text-indigo-600 hover:underline">Kembali</a>
                  </div>
              </div>
          </div>
      </div>
  </x-app-layout>
