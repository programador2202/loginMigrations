<?php

namespace App\Models;

use CodeIgniter\Model;

class Peso extends Model
{
    protected $table = 'superhero.promedio_peso_publisher';
    protected $returnType = 'array';
    protected $allowedFields = ['publisher_name', 'promedio_peso'];

    public function getAllPromedioPeso()
    {
        return $this->where('publisher_name IS NOT NULL')   
                    ->where('publisher_name !=', '')
                    ->where('promedio_peso >', 0)  
                    ->findAll();
    }
}
