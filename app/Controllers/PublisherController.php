<?php
namespace App\Controllers;
use App\Models\Publisher;

class PublisherController extends BaseController
{
     public function index(): string
    {
        // Cargar secciones HEADER + FOOTER
        $datos['header'] = view('Layouts/header');
        $datos['footer'] = view('Layouts/footer');

        // Cargar formulario personalizado
        return view('Grafico/BuscadorGrafico', $datos);
    }

    public function getDataInforme3()
    {
        $this->response->setContentType("application/json");

        // Obtener el array de publishers seleccionados desde POST JSON
        $input = $this->request->getJSON(true);
        $publishersSeleccionados = $input['publishers'] ?? [];

        $model = new Publisher();

        // Si no hay selección, devolver mensaje de alerta
        if (empty($publishersSeleccionados)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'No se seleccionaron publishers',
                'resumen' => []
            ]);
        }

        // Obtener datos filtrados desde el modelo
        $data = $model->getByPublishers($publishersSeleccionados);

        // Validación por si no se encuentran datos
        if (empty($data)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'No se encontraron superhéroes para los publishers seleccionados',
                'resumen' => []
            ]);
        }

        // Datos encontrados enviados en JSON
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Superhéroes encontrados exitosamente',
            'resumen' => $data
        ]);
    }
}
