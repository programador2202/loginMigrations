<?php

namespace App\Models;

use CodeIgniter\Model;

class ReportGender extends Model
{
    protected $table      = 'view_superhero_gender';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['id', 'superhero_name', 'full_name', 'gender'];

    public function getHeroes($generos = null, $limite = 10)
    {
        $builder = $this->builder();

        if (!empty($generos)) {
            $builder->whereIn('gender', $generos);
        }

        $builder->limit((int) $limite);

        return $builder->get()->getResult();
    }
}

