<?php

namespace App\Controllers;

use App\Models\ReportGender;
use Dompdf\Dompdf;
use Dompdf\Options;

class GraficoController extends BaseController
{
    public function index()
    {
        // Cargar secciones HEADER + FOOTER
        $datos['header'] = view('Layouts/header');
        $datos['footer'] = view('Layouts/footer');

        // Cargar formulario personalizado
        return view('Grafico/BuscadorGrafico', $datos);
    }
}