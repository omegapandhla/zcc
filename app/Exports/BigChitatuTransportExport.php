<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class BigChitatuTransportExport implements FromCollection, WithHeadings
{
    protected $currentYear;
    protected $previousYear;

    public function __construct()
    {
        $this->currentYear = date('Y');
        $this->previousYear = $this->currentYear - 1;
    }

    public function collection()
    {
        return DB::connection('mysql')
            ->table('level-1 as l1')
            ->join('censusdefe_rec as c', 'l1.level-1-id', '=', 'c.level-1-id')
            ->selectRaw(
                "
                CASE
                    WHEN l1.mode_of_transport = 1 THEN 'Bus'
                    WHEN l1.mode_of_transport = 2 THEN '24 Seater Minibus'
                    WHEN l1.mode_of_transport = 3 THEN 'Kombi'
                    WHEN l1.mode_of_transport = 4 THEN 'Lorry'
                    WHEN l1.mode_of_transport = 5 THEN 'Car'
                    WHEN l1.mode_of_transport = 6 THEN 'Ngoro'
                    WHEN l1.mode_of_transport = 7 THEN 'Tsoka'
                    ELSE 'Unknown'
                END AS transport_type,

                SUM(CASE WHEN c.m_year = ? THEN 1 ELSE 0 END) AS previous_year_total,

                SUM(CASE WHEN c.m_year = ? THEN 1 ELSE 0 END) AS current_year_total,

                (
                    SUM(CASE WHEN c.m_year = ? THEN 1 ELSE 0 END)
                    -
                    SUM(CASE WHEN c.m_year = ? THEN 1 ELSE 0 END)
                ) AS difference
                ",
                [
                    $this->previousYear,
                    $this->currentYear,
                    $this->currentYear,
                    $this->previousYear,
                ]
            )
            ->groupBy('l1.mode_of_transport')
            ->orderBy('l1.mode_of_transport')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Transport Type',
            'Previous Year Total',
            'Current Year Total',
            'Difference',
        ];
    }
}
