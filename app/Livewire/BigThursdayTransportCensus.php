<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;

class BigThursdayTransportCensus extends Component
{
    public $currentYear;
    public $previousYear;

    public function render()
    {
        $this->currentYear = date('Y');
        $this->previousYear = $this->currentYear - 1;

        $transportdata = DB::connection('mysql')
            ->table('level-1 as l1')
            ->join('censusdefe_rec as c', 'l1.level-1-id', '=', 'c.level-1-id')
            ->selectRaw("
                CASE
                    WHEN l1.mode_of_transport = 1 THEN 'Bus'
                    WHEN l1.mode_of_transport = 2 THEN '24 Seater Minibus'
                    WHEN l1.mode_of_transport = 3 THEN 'Kombi'
                    WHEN l1.mode_of_transport = 4 THEN 'Lorry'
                    WHEN l1.mode_of_transport = 5 THEN 'Car'
                    WHEN l1.mode_of_transport = 6 THEN 'Ngoro'
                    WHEN l1.mode_of_transport = 7 THEN 'Tsoka'
                    ELSE 'Unknown'
                END AS transport_label,

                SUM(
                    CASE
                        WHEN c.m_year = ?
                        AND l1.ungano_type IN (3,4,5)
                        THEN 1
                        ELSE 0
                    END
                ) AS three_day_total,

                SUM(
                    CASE
                        WHEN c.m_year = ?
                        AND l1.ungano_type = 5
                        THEN 1
                        ELSE 0
                    END
                ) AS sunday_total,

                SUM(
                    CASE
                        WHEN c.m_year = ?
                        THEN 1
                        ELSE 0
                    END
                ) AS cummulative_total
            ", [
                $this->currentYear,
                $this->currentYear,
                $this->currentYear,
            ])
            ->groupBy('l1.mode_of_transport')
            ->orderBy('l1.mode_of_transport')
            ->get();

        return view('livewire.big-thursday-transport-census', [
            'transportdata' => $transportdata,
            'currentYear' => $this->currentYear,
        ]);
    }
}
