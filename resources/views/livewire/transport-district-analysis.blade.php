@php
    $districtMapping = [
        // Bulawayo & Harare
        100 => 'Bulawayo',
        990 => 'Belvedere',
        992 => 'Waterfalls',
        993 => 'Kuwadzana',
        994 => 'Glen Norah',

        // Manicaland
        101 => 'Mutare',
        102 => 'Chipinge',
        103 => 'Buhera Rusape',
        104 => 'Tinazvo',
        105 => 'Devuli',

        // Mashonaland Central, East, West
        201 => 'Centenary',
        301 => 'Chitungwiza',
        302 => 'Marondera- Mutoko',
        303 => 'CENTRAL ESTATES',
        304 => 'HWEDZA-CHIKOMBA',
        401 => '1913',
        402 => 'Kadoma',
        403 => 'Mchipisa',
        404 => 'Chinhoi',

        // Matabeleland North & South
        501 => 'Hwange',
        601 => 'Beitbridge',
        602 => 'Hebron',

        // Midlands A & B
        701 => 'Gweru',
        702 => 'Shurugwi Chachacha',
        703 => 'Zvishavane',
        710 => 'Makore',
        711 => 'Cmb',
        712 => 'Kwekwe',
        713 => 'Mateta',
        714 => 'Defe',
        715 => 'Sai',
        716 => 'Gokwe',

        // Masvingo A & B
        800 => 'Muchenjeri',
        801 => 'Ngundu',
        802 => 'Renco',
        803 => 'Chiredzi',
        810 => 'Masvingo',
        811 => 'Nhema',
        812 => 'Mbungo',
        813 => 'Jerera',
        814 => 'Mutarara',
        815 => 'Sote',
        816 => 'Nerupiri',
        817 => 'Mazungunye',

        // South Africa (KZN, Cape Town, etc.)
        951 => 'KZN',
        952 => 'Capetown',
        953 => 'Pretoria',
        954 => 'Joburg',
        955 => 'Limpopo',

        // International
        1 => 'Zambia',
        961 => 'Mozambique',
        962 => 'Malawi',
        963 => 'Europe',
        964 => 'Asia',
        965 => 'Botswana',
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
            <h3 class="font-semibold text-green-800">Transport Analysis by District</h3>
            <p class="text-sm text-gray-600">
                View transport distribution by district and mode.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-green-600 text-white">
                    <tr>
                        <th class="px-6 py-4">District</th>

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
                                {{ $districtMapping[$data->district] ?? 'Unknown District (' . $data->district . ')' }}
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
    <div class="mt-4">
        {{ $transportdata->links() }}
    </div>
</div>
