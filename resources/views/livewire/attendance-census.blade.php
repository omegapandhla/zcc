<div>
    <div class="max-w-7xl mx-auto p-6">

        <!-- Header -->
        <div class="mb-6 flex items-center justify-between">
            {{-- <div>
            <h2 class="text-2xl font-bold text-green-700">TRANSPORT AND CENSUS SUMMARY UPDATE </h2>
            <p class="text-gray-500 mt-1">
                View and monitor transport and census data efficiently.
            </p>
        </div> --}}

            <a href="{{ route('transport.attendance_census_export') }}"
                class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg shadow hover:bg-green-700 transition">

                <!-- Export / Download Icon -->
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                    <path
                        d="M5 3h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2zm3.3 14L12 13.3 15.7 17H18l-5-5 5-5h-2.3L12 10.7 8.3 7H6l5 5-5 5h2.3z" />
                </svg>

                <span class="font-medium">Export Data</span>
            </a>
        </div>
        {{-- @dd($transportdata) --}}
        <!-- Table Card -->
        <div class="overflow-hidden bg-white border border-green-100 rounded-xl shadow-md">

            <div class="px-6 py-4 border-b border-green-100 bg-green-50">
                <h3 class="font-semibold text-green-800">ATTENDANCE CENSUS </h3>
                <p class="text-sm text-gray-600">
                    View all ATTENDANCE CENSUS data.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-green-600 text-white">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Wing</th>
                            <th class="px-6 py-4 font-semibold">Vakauya kubva Palm Sunday kusvika paBig Chitatu</th>
                            <th class="px-6 py-4 font-semibold">vauya kuUngano yeSunday School </th>
                            <th class="px-6 py-4 font-semibold">Cummalative (Vava muno)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($attendances as $data)
                            <tr class="hover:bg-green-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-900">
                                    {{ $data->wing }}
                                </td>

                                <td class="px-6 py-4 text-gray-900">
                                    {{ $data->three_day_total }}
                                </td>

                                <td class="px-6 py-4 text-gray-900">
                                    {{ $data->sunday_total }}
                                </td>

                                <td class="px-6 py-4 text-gray-900">
                                    @if ($data->cummulative_total > 0)
                                        <span class="text-green-600 font-semibold">
                                            +{{ $data->cummulative_total }}
                                        </span>
                                    @elseif($data->cummulative_total < 0)
                                        <span class="text-red-600 font-semibold">
                                            {{ $data->cummulative_total }}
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

</div>
