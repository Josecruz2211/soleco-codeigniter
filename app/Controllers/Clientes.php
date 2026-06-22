<?php

namespace App\Controllers;

use App\Models\ClienteModel;

class Clientes extends BaseController
{
    public function index()
    {
        $clienteModel = new ClienteModel();

        $data['clientes'] = $clienteModel->findAll();

        return view('clientes/index', $data);
    }

    public function crear()
    {
        return view('clientes/crear');
    }

    public function guardar()
    {
        $clienteModel = new ClienteModel();

        $clienteModel->save([
            'codigo_cliente' => $this->request->getPost('codigo_cliente'),
            'nombre_cliente' => $this->request->getPost('nombre_cliente'),
            'telefono' => $this->request->getPost('telefono'),
            'direccion' => $this->request->getPost('direccion'),
            'numero_cc' => $this->request->getPost('numero_cc')
        ]);

        return redirect()->to('/clientes');
    }

    public function editar($id)
{
    $clienteModel = new ClienteModel();

    $data['cliente'] = $clienteModel->find($id);

    return view('clientes/editar', $data);
}

public function actualizar($id)
{
    $clienteModel = new ClienteModel();

    $clienteModel->update($id, [
        'codigo_cliente' => $this->request->getPost('codigo_cliente'),
        'nombre_cliente' => $this->request->getPost('nombre_cliente'),
        'telefono' => $this->request->getPost('telefono'),
        'direccion' => $this->request->getPost('direccion'),
        'numero_cc' => $this->request->getPost('numero_cc')
    ]);

    return redirect()->to('/clientes');
    }

    public function eliminar($id)
{
    $clienteModel = new ClienteModel();

    $clienteModel->delete($id);

    return redirect()->to('/clientes');
    }

}