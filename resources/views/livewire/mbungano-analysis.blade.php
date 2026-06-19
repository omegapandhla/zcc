<div class="p-6 bg-white rounded-lg shadow-md">
    <h2 class="text-xl font-bold mb-4 text-gray-800">Mbungano Attendance Analysis ({{ $currentYear }})</h2>

    <div class="relative w-full style='max-height: 500px;'">
        <canvas id="mbunganoBarChart"></canvas>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('mbunganoBarChart').getContext('2d');

            // Injecting Livewire arrays safely into JS using JSON encoding
            const labels = @json($chartLabels);
            const threeDayData = @json($threeDayData);
            const sundayData = @json($sundayData);
            const cumulativeData = @json($cumulativeData);

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                            label: 'Vakauya kubva Palm Sunday kusvika paBig Chitatu)',
                            data: threeDayData,
                            backgroundColor: 'rgba(59, 130, 246, 0.8)', // Blue
                            borderColor: 'rgba(59, 130, 246, 1)',
                            borderWidth: 1
                        },
                        {
                            label: 'vauya kuUngano yeSunday School',
                            data: sundayData,
                            backgroundColor: 'rgba(16, 185, 129, 0.8)', // Green
                            borderColor: 'rgba(16, 185, 129, 1)',
                            borderWidth: 1
                        },
                        {
                            label: 'Cummalative (Vava muno)',
                            data: cumulativeData,
                            backgroundColor: 'rgba(245, 158, 11, 0.8)', // Amber
                            borderColor: 'rgba(245, 158, 11, 1)',
                            borderWidth: 1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Attendance Count'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Wings'
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false
                        }
                    }
                }
            });
        });
    </script>
</div>
