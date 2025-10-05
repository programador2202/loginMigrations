<?php

namespace App\Controllers;

use App\Models\ReportGender;
require_once APPPATH . 'Libraries/dompdf/dompdf/autoload.inc.php';
use Dompdf\Dompdf;
use Dompdf\Options;

class BuscadorFController extends BaseController
{

    public function index(): string
    {
        // Cargar secciones HEADER + FOOTER
        $datos['header'] = view('Layouts/header');
        $datos['footer'] = view('Layouts/footer');

        // Cargar formulario personalizado
        return view('Buscador4/buscador', $datos);
    }

    public function generarReporte()
    {
        $request = service('request');

        $titulo   = $request->getPost('titulo');
        $generos  = $request->getPost('genero'); 
        $limite   = $request->getPost('registros');

        // Aseguramos que $generos sea siempre un array
        if (!empty($generos) && !is_array($generos)) {
            $generos = [$generos];
        }

        // Instanciamos el modelo
        $model = new ReportGender();

        // Obtenemos los héroes filtrados por género y límite
        $heroes = $model->getHeroes($generos, $limite);

        // Pasar datos a la vista del PDF
        $data = [
            'titulo' => $titulo,
            'heroes' => $heroes
        ];

        // Cargar la vista HTML del PDF
        $html = view('Buscador4/pdf_template', $data);

        // Configuración de Dompdf
        $options = new Options();
        $options->set('isRemoteEnabled', true); // permite imágenes remotas
        $dompdf = new Dompdf($options);

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Descargar el PDF
        return $dompdf->stream("Reporte_Superheroes.pdf", ["Attachment" => true]);
    }
}
