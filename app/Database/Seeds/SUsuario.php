<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SUsuario extends Seeder
{ public function run()
    {
        //1. Registro(s)
        $data = [
            [
                'apellidos'     => 'Aimar Alexander',
                'nombres'       => 'Contreras Carrillo',
                'nomusuario'    => 'Acontreras',
                'claveacceso'   => password_hash('73989219$', PASSWORD_DEFAULT),
                'nivelacceso'   => 'ADMIN',
                'create_at'     => date('Y-m-d H:i:s'),
                'update_at'     => null
            ],
            [
                'apellidos'     => 'Fajardo Torres',
                'nombres'       => 'Monica',
                'nomusuario'    => 'mfajardo',
                'claveacceso'   => password_hash('User789*', PASSWORD_DEFAULT),
                'nivelacceso'   => 'USER',
                'create_at'     => date('Y-m-d H:i:s'),
                'update_at'     => null
            ]
        ];

        //2. Insertar en la tabla
        $this->db->table('usuarios')->insertBatch($data);

    }
}
