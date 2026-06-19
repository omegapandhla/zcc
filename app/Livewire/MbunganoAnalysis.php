<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;

class MbunganoAnalysis extends Component
{
    public $currentYear;
    public $previousYear;
    public $interDay;
    public $currentDay;

    // Public properties to hold data formatted for Chart.js
    public $chartLabels = [];
    public $threeDayData = [];
    public $sundayData = [];
    public $cumulativeData = [];

    public function render()
    {
        $this->currentYear = date('Y');
        $this->previousYear = $this->currentYear - 1;
        $this->interDay = $this->currentYear - 2;
        $this->currentDay = $this->currentYear - 3;

        $attendances = collect(
            DB::connection('mysql')->select(
                "
                SELECT
                    'Sungano' AS wing,
                    SUM(CASE WHEN c.m_year = ? AND l1.ungano_type IN (3,4,5) THEN c.sungano ELSE 0 END) AS three_day_total,
                    SUM(CASE WHEN c.m_year = ? AND l1.ungano_type = 5 THEN c.sungano ELSE 0 END) AS sunday_total,
                    SUM(CASE WHEN c.m_year = ? THEN c.sungano ELSE 0 END) AS cummulative_total
                FROM censusdefe_rec c
                INNER JOIN `level-1` l1
                    ON c.`level-1-id` = l1.`level-1-id`

                UNION ALL

                SELECT
                    'Ruwadzano' AS wing,
                    SUM(CASE WHEN c.m_year = ? AND l1.ungano_type IN (3,4,5) THEN c.ruwadzano ELSE 0 END) AS three_day_total,
                    SUM(CASE WHEN c.m_year = ? AND l1.ungano_type = 5 THEN c.ruwadzano ELSE 0 END) AS sunday_total,
                    SUM(CASE WHEN c.m_year = ? THEN c.ruwadzano ELSE 0 END) AS cummulative_total
                FROM censusdefe_rec c
                INNER JOIN `level-1` l1
                    ON c.`level-1-id` = l1.`level-1-id`

                UNION ALL

                SELECT
                    'Masvohwani' AS wing,
                    SUM(CASE WHEN c.m_year = ? AND l1.ungano_type IN (3,4,5) THEN c.masvohwani ELSE 0 END) AS three_day_total,
                    SUM(CASE WHEN c.m_year = ? AND l1.ungano_type = 5 THEN c.masvohwani ELSE 0 END) AS sunday_total,
                    SUM(CASE WHEN c.m_year = ? THEN c.masvohwani ELSE 0 END) AS cummulative_total
                FROM censusdefe_rec c
                INNER JOIN `level-1` l1
                    ON c.`level-1-id` = l1.`level-1-id`

                UNION ALL

                SELECT
                    'Sunday School' AS wing,
                    SUM(CASE WHEN c.m_year = ? AND l1.ungano_type IN (3,4,5) THEN c.sunday_school ELSE 0 END) AS three_day_total,
                    SUM(CASE WHEN c.m_year = ? AND l1.ungano_type = 5 THEN c.sunday_school ELSE 0 END) AS sunday_total,
                    SUM(CASE WHEN c.m_year = ? THEN c.sunday_school ELSE 0 END) AS cummulative_total
                FROM censusdefe_rec c
                INNER JOIN `level-1` l1
                    ON c.`level-1-id` = l1.`level-1-id`
                ",
                [
                    $this->currentYear,
                    $this->currentYear,
                    $this->currentYear,
                    $this->currentYear,
                    $this->currentYear,
                    $this->currentYear,
                    $this->currentYear,
                    $this->currentYear,
                    $this->currentYear,
                    $this->currentYear,
                    $this->currentYear,
                    $this->currentYear,
                ]
            )
        );

        // Format the structured data for the graph
        $this->chartLabels    = $attendances->pluck('wing')->toArray();
        // Using intval to ensure the arrays contain clear numeric types for JavaScript
        $this->threeDayData   = $attendances->pluck('three_day_total')->map(fn($val) => intval($val))->toArray();
        $this->sundayData     = $attendances->pluck('sunday_total')->map(fn($val) => intval($val))->toArray();
        $this->cumulativeData = $attendances->pluck('cummulative_total')->map(fn($val) => intval($val))->toArray();

        return view('livewire.mbungano-analysis', [
            'attendances' => $attendances
        ]);
    }
}
