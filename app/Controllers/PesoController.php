<?php

namespace App\Controllers;

use App\Models\Peso;
use App\Models\PublisherModel;

class PesoController extends BaseController
{
    protected $model;

    public function index()
    {

         // Cargar secciones HEADER + FOOTER
        $datos['header'] = view('Layouts/header');
        $datos['footer'] = view('Layouts/footer');

        // Cargar formulario personalizado
        return view('Peso/Peso', $datos);
    }

    // API para obtener promedio de peso
    public function getPromedioPeso()
    {
        $this->model = new Peso(); 
        $data = $this->model->getAllPromedioPeso();
        return $this->response->setJSON($data);
    }
}
