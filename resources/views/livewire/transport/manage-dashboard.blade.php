<div x-data="{ activeTab: 'dashboard' }" class="flex flex-col w-full h-full rounded-2xl bg-gray-50 border border-green-100 shadow-sm">

    <!-- Header -->
    <div class="px-6 py-4 border-b bg-gradient-to-r from-green-600 to-emerald-600 rounded-t-2xl">
        <h2 class="text-white font-semibold text-lg">
            Church Census Dashboard
        </h2>
        <p class="text-green-100 text-sm">
            Transport, Attendance & Summary Reports
        </p>
    </div>

    <!-- Tabs -->
    <div class="px-4 md:px-6 pt-4 bg-white">
        <ul class="flex flex-wrap gap-2 border-b border-green-100">

            <li>
                <button @click="activeTab = 'dashboard'"
                    :class="activeTab === 'dashboard'
                        ?
                        'bg-green-600 text-white shadow' :
                        'text-gray-600 hover:bg-green-50'"
                    class="px-4 py-2 rounded-lg text-sm font-medium transition">
                    Bus Summary
                </button>
            </li>

            <li>
                <button @click="activeTab = 'transport'"
                    :class="activeTab === 'transport'
                        ?
                        'bg-green-600 text-white shadow' :
                        'text-gray-600 hover:bg-green-50'"
                    class="px-4 py-2 rounded-lg text-sm font-medium transition">
                    Transport Census {{ date('Y') }}
                </button>
            </li>

            <li>
                <button @click="activeTab = 'attendance'"
                    :class="activeTab === 'attendance'
                        ?
                        'bg-green-600 text-white shadow' :
                        'text-gray-600 hover:bg-green-50'"
                    class="px-4 py-2 rounded-lg text-sm font-medium transition">
                    Attendance Census
                </button>
            </li>


            <li>
                <button @click="activeTab = 'district-analysis'"
                    :class="activeTab === 'district-analysis'
                        ?
                        'bg-green-600 text-white shadow' :
                        'text-gray-600 hover:bg-green-50'"
                    class="px-4 py-2 rounded-lg text-sm font-medium transition">
                    District Analysis
                </button>
            </li>

            <li>
                <button @click="activeTab = 'country-analysis'"
                    :class="activeTab === 'country-analysis'
                        ?
                        'bg-green-600 text-white shadow' :
                        'text-gray-600 hover:bg-green-50'"
                    class="px-4 py-2 rounded-lg text-sm font-medium transition">
                    Country Analysis
                </button>
            </li>
        </ul>
    </div>

    <!-- Content -->
    <div class="p-6">

        <!-- Dashboard -->
        <div x-show="activeTab === 'dashboard'" x-transition>
            <div class="mb-4">
                <h3 class="text-lg font-semibold text-green-700">
                    Big Chitatu Summary
                </h3>
                <p class="text-sm text-gray-500">
                    Overview of transport movements and totals.
                </p>
            </div>

            <div class="bg-white p-4 rounded-xl shadow border border-green-50">
                <livewire:transport.transport-summary />
            </div>
        </div>

        <!-- Transport -->
        <div x-show="activeTab === 'transport'" x-transition>
            <div class="mb-4">
                <h3 class="text-lg font-semibold text-green-700">
                    Big Thursday Transport & Census {{ date('Y') }}
                </h3>
                <p class="text-sm text-gray-500">
                    Detailed transport breakdown by vehicle type.
                </p>
            </div>

            <div class="bg-white p-4 rounded-xl shadow border border-green-50">
                <livewire:big-thursday-transport-census />
            </div>
        </div>

        <!-- Attendance -->
        <div x-show="activeTab === 'attendance'" x-transition>
            <div class="mb-4">
                <h3 class="text-lg font-semibold text-green-700">
                    Attendance Census
                </h3>
                <p class="text-sm text-gray-500">
                    Wing-based attendance summary report.
                </p>
            </div>

            <div class="bg-white p-4 rounded-xl shadow border border-green-50">
                <livewire:attendance-census />
            </div>
        </div>

        <!-- District Analysis -->
        <div x-show="activeTab === 'district-analysis'" x-transition>
            <div class="mb-4">
                <h3 class="text-lg font-semibold text-green-700">
                    District Analysis
                </h3>
                <p class="text-sm text-gray-500">
                    District-based transport analysis report.
                </p>
            </div>

            <div class="bg-white p-4 rounded-xl shadow border border-green-50">
                <livewire:transport-district-analysis />
            </div>
        </div>

        <!-- Country Analysis -->
        <div x-show="activeTab === 'country-analysis'" x-transition>
            <div class="mb-4">
                <h3 class="text-lg font-semibold text-green-700">
                    Country Analysis
                </h3>
                <p class="text-sm text-gray-500">
                    Country-based transport analysis report.
                </p>
            </div>

            <div class="bg-white p-4 rounded-xl shadow border border-green-50">
                <livewire:transport-diaspora-analysis />
            </div>
        </div>

    </div>
</div>
