<?php

namespace App\Models;
use CodeIgniter\Model;

class Usuario extends Model{

  protected $table = 'usuarios';

  //Campos de auditoría
  protected $createdField = 'create_at'; //create_at DATETIME DEFAULT NOW(); <<< SQL
  protected $updatedField = 'update_at'; //CI4 actualizará este campo cuando detecte UPDATE

  /**
   * Retorna el registro del nombre del usuario indicado
   * @param mixed $nomusuario
   * @return void
   */
  public function getUser($nomusuario = ''):array|object|null
  {
    $usuario = $this->where('nomusuario', $nomusuario)->first();
    return $usuario;
  }

}