<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\MuralInspection;

class MuralInspectionReportsController extends Controller
{
    //
    public function index() {
        return view('reports.index');
    }

    private function getReportData(): array {
        //REPORTS
        $datas = MuralInspection::query() -> latest() -> get();

        return [
            'datas' => $datas,
            'user' => auth() -> user()
        ];
    }

    public function exportPDF() {
        $datas = $this -> getReportData();

        $pdf = Pdf::loadView('reports.pdf', $datas)
             -> setPaper('a4', 'portrait');

        return $pdf -> stream('muralinspectionreport.pdf');
    }
}
