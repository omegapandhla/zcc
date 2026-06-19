<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

class TransportDistrictAnalysis extends Component
{
    // Use the Livewire pagination trait
    use WithPagination;

    public $currentYear;
    public $previousYear;

    public function render()
    {
        $this->currentYear = date('Y');
        $this->previousYear = $this->currentYear - 1;

        // Wrapped table 'level-1' in backticks to prevent SQL errors due to the hyphen
        $transportdata = DB::connection('mysql')
            ->table('level-1 as l1')
            ->join('censusdefe_rec as c', 'l1.level-1-id', '=', 'c.level-1-id')
            ->selectRaw("
                c.district,

                /* =========================
                   PREVIOUS YEAR
                ========================= */
                SUM(CASE WHEN c.m_year = ? AND l1.mode_of_transport = 1 THEN 1 ELSE 0 END) AS prev_bus,
                SUM(CASE WHEN c.m_year = ? AND l1.mode_of_transport = 2 THEN 1 ELSE 0 END) AS prev_minibus,
                SUM(CASE WHEN c.m_year = ? AND l1.mode_of_transport = 3 THEN 1 ELSE 0 END) AS prev_kombi,
                SUM(CASE WHEN c.m_year = ? AND l1.mode_of_transport = 4 THEN 1 ELSE 0 END) AS prev_lorry,
                SUM(CASE WHEN c.m_year = ? AND l1.mode_of_transport = 5 THEN 1 ELSE 0 END) AS prev_car,
                SUM(CASE WHEN c.m_year = ? AND l1.mode_of_transport = 6 THEN 1 ELSE 0 END) AS prev_ngoro,
                SUM(CASE WHEN c.m_year = ? AND l1.mode_of_transport = 7 THEN 1 ELSE 0 END) AS prev_tsoka,

                /* =========================
                   CURRENT YEAR
                ========================= */
                SUM(CASE WHEN c.m_year = ? AND l1.mode_of_transport = 1 THEN 1 ELSE 0 END) AS curr_bus,
                SUM(CASE WHEN c.m_year = ? AND l1.mode_of_transport = 2 THEN 1 ELSE 0 END) AS curr_minibus,
                SUM(CASE WHEN c.m_year = ? AND l1.mode_of_transport = 3 THEN 1 ELSE 0 END) AS curr_kombi,
                SUM(CASE WHEN c.m_year = ? AND l1.mode_of_transport = 4 THEN 1 ELSE 0 END) AS curr_lorry,
                SUM(CASE WHEN c.m_year = ? AND l1.mode_of_transport = 5 THEN 1 ELSE 0 END) AS curr_car,
                SUM(CASE WHEN c.m_year = ? AND l1.mode_of_transport = 6 THEN 1 ELSE 0 END) AS curr_ngoro,
                SUM(CASE WHEN c.m_year = ? AND l1.mode_of_transport = 7 THEN 1 ELSE 0 END) AS curr_tsoka
            ", [
                /* previous year bindings */
                $this->previousYear,
                $this->previousYear,
                $this->previousYear,
                $this->previousYear,
                $this->previousYear,
                $this->previousYear,
                $this->previousYear,

                /* current year bindings */
                $this->currentYear,
                $this->currentYear,
                $this->currentYear,
                $this->currentYear,
                $this->currentYear,
                $this->currentYear,
                $this->currentYear
            ])
            ->groupBy('c.district')
            ->orderBy('c.district')
            ->paginate(10); // Changed from ->get() to ->paginate()

        return view('livewire.transport-district-analysis', [
            'transportdata' => $transportdata
        ]);
    }
}
