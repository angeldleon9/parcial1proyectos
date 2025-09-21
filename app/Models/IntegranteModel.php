<?php namespace App\Models;

use CodeIgniter\Model;

class IntegranteModel extends Model
{
    protected $table = 'integrantes';
    protected $primaryKey = 'integrante_id';
    protected $allowedFields = [
        'nombre', 'apellido', 'fecha_nacimiento', 'fecha_muerte', 'web_oficial', 'pais_nacimiento'
    ];
    protected $useTimestamps = false;
}
