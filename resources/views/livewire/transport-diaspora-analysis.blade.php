<div>
    d@php
        $countryMapping = [
            1 => 'Zimbabwe',
            2 => 'South Africa',
            3 => 'Zambia',
            4 => 'Mozambique',
            5 => 'Malawi',
            6 => 'Europe',
            7 => 'Asia',
            8 => 'Botswana',
        ];
    @endphp

    <div class="max-w-7xl mx-auto p-6">

        <div class="mb-6 flex items-center justify-between">
            <a href="#"
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-green-600 text-white font-semibold text-sm rounded-xl
            shadow-sm hover:bg-green-700 hover:shadow-md active:scale-[0.98]
            transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-green-400">

                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                    <path
                        d="M5 3h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2zm3.3 14L12 13.3 15.7 17H18l-5-5 5-5h-2.3L12 10.7 8.3 7H6l5 5-5 5h2.3z" />
                </svg>

                <span>Export Excel</span>
            </a>
        </div>

        <div class="overflow-hidden bg-white border border-green-100 rounded-xl shadow-md">

            <div class="px-6 py-4 border-b border-green-100 bg-green-50">
                <h3 class="font-semibold text-green-800">Transport Analysis by Country</h3>
                <p class="text-sm text-gray-600">
                    View transport distribution by country and mode.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">

                    <thead class="bg-green-600 text-white">
                        <tr>
                            <th class="px-6 py-4">Country</th>

                            <th class="px-6 py-4">Prev Bus</th>
                            <th class="px-6 py-4">Prev Minibus</th>
                            <th class="px-6 py-4">Prev Kombi</th>
                            <th class="px-6 py-4">Prev Lorry</th>
                            <th class="px-6 py-4">Prev Car</th>
                            <th class="px-6 py-4">Prev Ngoro</th>
                            <th class="px-6 py-4">Prev Tsoka</th>

                            <th class="px-6 py-4">Curr Bus</th>
                            <th class="px-6 py-4">Curr Minibus</th>
                            <th class="px-6 py-4">Curr Kombi</th>
                            <th class="px-6 py-4">Curr Lorry</th>
                            <th class="px-6 py-4">Curr Car</th>
                            <th class="px-6 py-4">Curr Ngoro</th>
                            <th class="px-6 py-4">Curr Tsoka</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($transportdata as $data)
                            <tr class="hover:bg-green-50">

                                <td class="px-6 py-4 font-semibold text-gray-900">
                                    {{ $countryMapping[$data->country] ?? 'Unknown Country (' . $data->country . ')' }}
                                </td>

                                <td class="px-6 py-4">{{ $data->prev_bus }}</td>
                                <td class="px-6 py-4">{{ $data->prev_minibus }}</td>
                                <td class="px-6 py-4">{{ $data->prev_kombi }}</td>
                                <td class="px-6 py-4">{{ $data->prev_lorry }}</td>
                                <td class="px-6 py-4">{{ $data->prev_car }}</td>
                                <td class="px-6 py-4">{{ $data->prev_ngoro }}</td>
                                <td class="px-6 py-4">{{ $data->prev_tsoka }}</td>

                                <td class="px-6 py-4">{{ $data->curr_bus }}</td>
                                <td class="px-6 py-4">{{ $data->curr_minibus }}</td>
                                <td class="px-6 py-4">{{ $data->curr_kombi }}</td>
                                <td class="px-6 py-4">{{ $data->curr_lorry }}</td>
                                <td class="px-6 py-4">{{ $data->curr_car }}</td>
                                <td class="px-6 py-4">{{ $data->curr_ngoro }}</td>
                                <td class="px-6 py-4">{{ $data->curr_tsoka }}</td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="15" class="px-6 py-4 text-center text-gray-500">
                                    No transport data found.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-4">
        {{ $transportdata->links() }}
    </div>
</div>
