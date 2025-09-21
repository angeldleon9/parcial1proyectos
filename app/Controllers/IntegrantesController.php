<?php 

namespace App\Controllers;

use App\Models\IntegranteModel;
use CodeIgniter\Controller;

class IntegrantesController extends Controller
{
    protected $integranteModel;

    public function __construct()
    {
        $this->integranteModel = new IntegranteModel();
        helper(['form', 'url']);
    }

    // a. Mostrar todos los registros
    public function index()
    {
        $data['integrantes'] = $this->integranteModel->findAll();
        echo view('integrantes/index', $data);
    }

    // b. Mostrar formulario para crear nuevo integrante
    public function create()
    {
        echo view('integrantes/create');
    }

    // b. Guardar nuevo integrante
    public function store()
    {
        $validation = $this->validate([
            'nombre' => 'required|max_length[50]',
            'apellido' => 'required|max_length[50]',
            'fecha_nacimiento' => 'required|valid_date',
            'fecha_muerte' => 'permit_empty|valid_date',
            'web_oficial' => 'permit_empty|valid_url',
            'pais_nacimiento' => 'required|max_length[50]'
        ]);

        if (!$validation) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->integranteModel->save([
            'nombre' => $this->request->getPost('nombre'),
            'apellido' => $this->request->getPost('apellido'),
            'fecha_nacimiento' => $this->request->getPost('fecha_nacimiento'),
            'fecha_muerte' => $this->request->getPost('fecha_muerte'),
            'web_oficial' => $this->request->getPost('web_oficial'),
            'pais_nacimiento' => $this->request->getPost('pais_nacimiento')
        ]);

        return redirect()->to(base_url('/public/integrantes'))->with('success', 'Integrante creado correctamente.');
    }

    // d. Mostrar formulario para editar un integrante
    public function edit($id = null)
    {
        $integrante = $this->integranteModel->find($id);
        if (!$integrante) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Integrante no encontrado: $id");
        }
        $data['integrante'] = $integrante;
        echo view('integrantes/edit', $data);
    }

    // d. Actualizar integrante
    public function update($id = null)
    {
        $validation = $this->validate([
            'nombre' => 'required|max_length[50]',
            'apellido' => 'required|max_length[50]',
            'fecha_nacimiento' => 'required|valid_date',
            'fecha_muerte' => 'permit_empty|valid_date',
            'web_oficial' => 'permit_empty|valid_url',
            'pais_nacimiento' => 'required|max_length[50]'
        ]);

        if (!$validation) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->integranteModel->update($id, [
            'nombre' => $this->request->getPost('nombre'),
            'apellido' => $this->request->getPost('apellido'),
            'fecha_nacimiento' => $this->request->getPost('fecha_nacimiento'),
            'fecha_muerte' => $this->request->getPost('fecha_muerte'),
            'web_oficial' => $this->request->getPost('web_oficial'),
            'pais_nacimiento' => $this->request->getPost('pais_nacimiento')
        ]);

        return redirect()->to(base_url('/public/integrantes'))->with('success', 'Integrante actualizado correctamente.');
    }

    // c. Eliminar integrante
    public function delete($id = null)
    {
        $this->integranteModel->delete($id);
        return redirect()->to(base_url('/public/integrantes'))->with('success', 'Integrante eliminado correctamente.');
    }
}
