<?php

namespace App\Livewire;

use Illuminate\Support\Facades\DB;
use Livewire\Component;


class AttendanceCensus extends Component
{
    public $currentYear;
    public $previousYear;
    public $interDay;
    public $currentDay;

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

        return view('livewire.attendance-census', [
            'attendances' => $attendances,
        ]);
    }
}
