<?php

namespace App\Http\Controllers;

use App\Exports\AttendanceCensusExport;
use App\Exports\BigChitatuTransportExport;
use App\Exports\BigThursdayTransportExport;
use Maatwebsite\Excel\Facades\Excel;

class DashboardController extends Controller
{
    public function export()
    {
        return Excel::download(new BigChitatuTransportExport, 'transport_data.xlsx');
    }

    public function exportThursdayTransport()
    {
        return Excel::download(new BigThursdayTransportExport, 'thursday_transport_data.xlsx');
    }
    public function exportAttendanceCensus()
    {
        return Excel::download(new AttendanceCensusExport, 'attendance_census_data.xlsx');
    }
}
