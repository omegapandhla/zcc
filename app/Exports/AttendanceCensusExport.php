<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AttendanceCensusExport implements FromCollection, WithHeadings
{
    public $currentYear;
    public $previousYear;
    public $interDay;
    public $currentDay;

    public function __construct()
    {
        $this->currentYear = date('Y');
        $this->previousYear = $this->currentYear - 1;
        $this->interDay = $this->currentYear - 2;
        $this->currentDay = $this->currentYear - 3;
    }

    public function collection()
    {
        return collect(DB::connection('mysql')->select("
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
                SUM(CASE WHEN c.m_year = ? AND l1.ungano_type IN (3,4,5) THEN c.ruwadzano ELSE 0 END),
                SUM(CASE WHEN c.m_year = ? AND l1.ungano_type = 5 THEN c.ruwadzano ELSE 0 END),
                SUM(CASE WHEN c.m_year = ? THEN c.ruwadzano ELSE 0 END)
            FROM censusdefe_rec c
            INNER JOIN `level-1` l1
                ON c.`level-1-id` = l1.`level-1-id`

            UNION ALL

            SELECT
                'Masvohwani' AS wing,
                SUM(CASE WHEN c.m_year = ? AND l1.ungano_type IN (3,4,5) THEN c.masvohwani ELSE 0 END),
                SUM(CASE WHEN c.m_year = ? AND l1.ungano_type = 5 THEN c.masvohwani ELSE 0 END),
                SUM(CASE WHEN c.m_year = ? THEN c.masvohwani ELSE 0 END)
            FROM censusdefe_rec c
            INNER JOIN `level-1` l1
                ON c.`level-1-id` = l1.`level-1-id`

            UNION ALL

            SELECT
                'Sunday School' AS wing,
                SUM(CASE WHEN c.m_year = ? AND l1.ungano_type IN (3,4,5) THEN c.sunday_school ELSE 0 END),
                SUM(CASE WHEN c.m_year = ? AND l1.ungano_type = 5 THEN c.sunday_school ELSE 0 END),
                SUM(CASE WHEN c.m_year = ? THEN c.sunday_school ELSE 0 END)
            FROM censusdefe_rec c
            INNER JOIN `level-1` l1
                ON c.`level-1-id` = l1.`level-1-id`
        ", [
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
        ]));
    }

    public function headings(): array
    {
        return [
            'Wing',
            'Vakauya kubva Palm Sunday kusvika paBig Chitatu',
            'Vauya kuUngano yeSunday School',
            'Cummalative (Vava muno)',
        ];
    }
}
