<?php

use App\Http\Controllers\DashboardController;
use App\Livewire\AttendanceCensus;
use App\Livewire\BigThursdayTransportCensus;
use App\Livewire\MbunganoAnalysis;
use App\Livewire\Transport\ManageDashboard;

use App\Livewire\Transport\TransportSummary;
use App\Livewire\TransportDiasporaAnalysis;
use App\Livewire\TransportDistrictAnalysis;
use Illuminate\Support\Facades\Route;


Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__ . '/settings.php';

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('transport/summary', ManageDashboard::class)->name('transport.summary');
    Route::get('transport/transport', TransportSummary::class)->name('transport.transport');
    Route::get('transport/big-thursday-transport-census', BigThursdayTransportCensus::class)->name('transport.big-thursday-transport-census');
    Route::get('transport/attendance-census', AttendanceCensus::class)->name('transport.attendance-census');
    Route::get('/export', [DashboardController::class, 'export'])->name('transport.chitatu_export');
    Route::get('/thursdayexport', [DashboardController::class, 'exportThursdayTransport'])->name('transport.thursday_transport_export');
    Route::get('/attendanceexport', [DashboardController::class, 'exportAttendanceCensus'])->name('transport.attendance_census_export');
    Route::get('transport/district-analysis', TransportDistrictAnalysis::class)->name('transport.district-analysis');
    Route::get('transport/country-analysis', TransportDiasporaAnalysis::class)->name('transport.country-analysis');
    Route::get('transport/mbungano-analysis', MbunganoAnalysis::class)->name('transport.mbungano-analysis');
});
