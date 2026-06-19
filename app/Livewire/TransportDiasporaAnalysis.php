<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination; // 1. Import the pagination trait
use Illuminate\Support\Facades\DB;

class TransportDiasporaAnalysis extends Component
{
    use WithPagination; // 2. Use the pagination trait

    public $currentYear;
    public $previousYear;

    public function render()
    {
        $this->currentYear = date('Y');
        $this->previousYear = $this->currentYear - 1;

        // 3. Wrapped 'level-1' in backticks to prevent SQL syntax errors
        $transportdata = DB::connection('mysql')
            ->table('level-1 as l1')
            ->join('censusdefe_rec as c', 'l1.level-1-id', '=', 'c.level-1-id')
            ->selectRaw("
                c.country,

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
            ->groupBy('c.country')
            ->orderBy('c.country')
            ->paginate(10); // 4. Changed from ->get() to ->paginate()

        return view('livewire.transport-diaspora-analysis', [
            'transportdata' => $transportdata
        ]);
    }
}
