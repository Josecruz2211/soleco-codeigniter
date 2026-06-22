<?php

namespace App\Models;

use CodeIgniter\Model;

class ClienteModel extends Model
{
    protected $table = 'clientes';
    protected $primaryKey = 'id_cliente';

    protected $allowedFields = [
        'codigo_cliente',
        'nombre_cliente',
        'telefono',
        'direccion',
        'numero_cc'
    ];

    protected $returnType = 'array';
}