<?php

namespace App\Controllers;

use App\Models\PositionModel;

class PositionController extends BaseController
{
    protected $positionModel;

    public function __construct()
    {
        $this->positionModel = new PositionModel();
    }

    public function index()
    {
        $data['positions'] = $this->positionModel->findAll();
        return view('positions/index', $data);
    }

    public function create()
    {
        return view('positions/create');
    }

    public function store()
    {
        $this->positionModel->save([
            'position_name' => $this->request->getPost('position_name')
        ]);

        return redirect()->to('/positions');
    }

    public function edit($id)
    {
        $data['position'] = $this->positionModel->find($id);
        return view('positions/edit', $data);
    }

    public function update($id)
    {
        $this->positionModel->update($id, [
            'position_name' => $this->request->getPost('position_name')
        ]);

        return redirect()->to('/positions');
    }

    public function delete($id)
    {
        $this->positionModel->delete($id);
        return redirect()->to('/positions');
    }
}