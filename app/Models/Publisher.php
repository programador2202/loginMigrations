<?php

namespace App\Models;

use CodeIgniter\Model;

class Publisher extends Model
{
    protected $table      = 'total_por_publisher_especificos';
    protected $primaryKey = null;
    protected $returnType = 'array';
    protected $allowedFields = ['publisher_name', 'total'];


    public function getByPublishers(array $publishers)
    {
        if (empty($publishers)) {
            return []; 
        }

        return $this->whereIn('publisher_name', $publishers)->findAll();
    }
}