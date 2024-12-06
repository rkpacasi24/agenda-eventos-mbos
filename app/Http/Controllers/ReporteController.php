<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Evento;
use App\Models\Prestamo;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class ReporteController extends Controller
{
    public function index()
    {
        return view('reporte.index');
    }

    public function solicitudEvento(Evento $evento)
    {
        $prestamos = Prestamo::where('evento_id', $evento->id)->get();
        $pdf = PDF::loadView('pdf.solicitud-evento', [
            'evento' => $evento,
            'prestamos' =>$prestamos
        ]);
        return $pdf->stream();
        //return view('pdf.solicitud-evento');
    }
}
