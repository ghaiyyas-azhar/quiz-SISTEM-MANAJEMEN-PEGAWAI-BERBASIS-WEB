<?php

namespace App\Controllers;

use App\Models\EmployeeModel;
use App\Models\DepartmentModel;
use App\Models\PositionModel;
use App\Models\UserModel;

class EmployeeController extends BaseController
{
    protected $employeeModel;
    protected $departmentModel;
    protected $positionModel;
    protected $userModel;

    public function __construct()
    {
        $this->employeeModel = new EmployeeModel();
        $this->departmentModel = new DepartmentModel();
        $this->positionModel = new PositionModel();
        $this->userModel = new UserModel();
        helper(['form']);
    }

    // =======================
    // LIST DATA
    // =======================
    public function index()
    {
        $data['employees'] = $this->employeeModel
            ->select('employees.*, users.name, departments.department_name, positions.position_name')
            ->join('users','users.id = employees.user_id')
            ->join('departments','departments.id = employees.department_id')
            ->join('positions','positions.id = employees.position_id')
            ->findAll();

        return view('employees/index',$data);
    }

    // =======================
    // FORM CREATE
    // =======================
    public function create()
    {
        $data['departments'] = $this->departmentModel->findAll();
        $data['positions']   = $this->positionModel->findAll();
        $data['users']       = $this->userModel->where('role','pegawai')->findAll();

        return view('employees/create',$data);
    }

    // =======================
    // SIMPAN DATA
    // =======================
    public function store()
    {
        $rules = [
            'nip'   => 'required|is_unique[employees.nip]',
            'photo' => 'uploaded[photo]|is_image[photo]|max_size[photo,2048]'
        ];

        if(!$this->validate($rules)){
            return redirect()->back()->withInput();
        }

        $file = $this->request->getFile('photo');
        $newName = null;

        if($file && $file->isValid()){
            $newName = $file->getRandomName();
            $file->move('uploads/employees',$newName);
        }

        $this->employeeModel->save([
            'user_id'       => $this->request->getPost('user_id'),
            'department_id' => $this->request->getPost('department_id'),
            'position_id'   => $this->request->getPost('position_id'),
            'nip'           => $this->request->getPost('nip'),
            'gender'        => $this->request->getPost('gender'),
            'phone'         => $this->request->getPost('phone'),
            'address'       => $this->request->getPost('address'),
            'salary'        => $this->request->getPost('salary'),
            'photo'         => $newName
        ]);

        return redirect()->to('/employees');
    }

    // =======================
    // FORM EDIT
    // =======================
    public function edit($id)
    {
        $data['employee']    = $this->employeeModel->find($id);
        $data['departments'] = $this->departmentModel->findAll();
        $data['positions']   = $this->positionModel->findAll();
        $data['users']       = $this->userModel->where('role','pegawai')->findAll();

        return view('employees/edit',$data);
    }

    // =======================
    // UPDATE
    // =======================
    public function update($id)
    {
        $employee = $this->employeeModel->find($id);

        $file = $this->request->getFile('photo');
        $newName = $employee['photo'];

        if($file && $file->isValid()){
            if($employee['photo'] && file_exists('uploads/employees/'.$employee['photo'])){
                unlink('uploads/employees/'.$employee['photo']);
            }

            $newName = $file->getRandomName();
            $file->move('uploads/employees',$newName);
        }

        $this->employeeModel->update($id,[
            'user_id'       => $this->request->getPost('user_id'),
            'department_id' => $this->request->getPost('department_id'),
            'position_id'   => $this->request->getPost('position_id'),
            'nip'           => $this->request->getPost('nip'),
            'gender'        => $this->request->getPost('gender'),
            'phone'         => $this->request->getPost('phone'),
            'address'       => $this->request->getPost('address'),
            'salary'        => $this->request->getPost('salary'),
            'photo'         => $newName
        ]);

        return redirect()->to('/employees');
    }

    // =======================
    // DELETE
    // =======================
    public function delete($id)
    {
        $employee = $this->employeeModel->find($id);

        if($employee['photo'] && file_exists('uploads/employees/'.$employee['photo'])){
            unlink('uploads/employees/'.$employee['photo']);
        }

        $this->employeeModel->delete($id);

        return redirect()->to('/employees');
    }
}