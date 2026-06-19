<div class="max-w-7xl mx-auto p-6">

    <!-- Header -->
    <div class="mb-6 flex items-center justify-between">
        {{-- <div>
            <h2 class="text-2xl font-bold text-green-700">TRANSPORT AND CENSUS SUMMARY UPDATE </h2>
            <p class="text-gray-500 mt-1">
                View and monitor transport and census data efficiently.
            </p>
        </div> --}}


        <a href="{{ route('transport.chitatu_export') }}"
            class="inline-flex items-center gap-2 px-5 py-2.5 bg-green-600 text-white font-semibold text-sm rounded-xl
          shadow-sm hover:bg-green-700 hover:shadow-md active:scale-[0.98]
          transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-green-400">

            <!-- Icon -->
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                <path
                    d="M5 3h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2zm3.3 14L12 13.3 15.7 17H18l-5-5 5-5h-2.3L12 10.7 8.3 7H6l5 5-5 5h2.3z" />
            </svg>

            <span>Export Excel</span>
        </a>
    </div>
    {{-- @dd($transportdata) --}}
    <!-- Table Card -->
    <div class="overflow-hidden bg-white border border-green-100 rounded-xl shadow-md">

        <div class="px-6 py-4 border-b border-green-100 bg-green-50">
            <h3 class="font-semibold text-green-800">Transport and Census Data</h3>
            <p class="text-sm text-gray-600">
                View and manage all transport and census information.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-green-600 text-white">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Vehicle type</th>
                        <th class="px-6 py-4 font-semibold">Previous year</th>
                        <th class="px-6 py-4 font-semibold">Current year</th>
                        <th class="px-6 py-4 font-semibold">Difference</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($transportdata as $data)
                        <tr class="hover:bg-green-50 transition">
                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ $data->transport_label }}
                            </td>

                            <td class="px-6 py-4 text-gray-900">
                                {{ $data->previous_year_total }}
                            </td>

                            <td class="px-6 py-4 text-gray-900">
                                {{ $data->current_year_total }}
                            </td>

                            <td class="px-6 py-4 text-gray-900">
                                @if ($data->difference > 0)
                                    <span class="text-green-600 font-semibold">
                                        +{{ $data->difference }}
                                    </span>
                                @elseif($data->difference < 0)
                                    <span class="text-red-600 font-semibold">
                                        {{ $data->difference }}
                                    </span>
                                @else
                                    <span class="text-gray-600">0</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                                No transport data found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

    </div>
</div>
