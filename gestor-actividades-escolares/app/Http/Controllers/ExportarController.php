<?php

namespace App\Http\Controllers;


use App\Models\Actividad;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportarController extends Controller
{
    public function exportarPDF(Actividad $actividad)
    {
        $alumnos = $actividad->alumnos;

        $pdf = Pdf::loadView('exportar.actividad_pdf', compact('actividad', 'alumnos'));

        // Aquí es donde se define el nombre del archivo PDF que se va a descargar
        return $pdf->download('inscritos_' . $actividad->nombre . '.pdf');
    }
}

