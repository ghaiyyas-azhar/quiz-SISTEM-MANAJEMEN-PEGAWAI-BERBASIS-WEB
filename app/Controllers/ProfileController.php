<?php

namespace App\Controllers;

use App\Models\EmployeeModel;

class ProfileController extends BaseController
{
    protected $employeeModel;

    public function __construct()
    {
        $this->employeeModel = new EmployeeModel();
    }

    public function index()
    {
        $id = session()->get('id');

        $data['pegawai'] = $this->employeeModel
            ->select('employees.*, users.name, departments.department_name, positions.position_name')
            ->join('users','users.id = employees.user_id')
            ->join('departments','departments.id = employees.department_id')
            ->join('positions','positions.id = employees.position_id')
            ->where('user_id',$id)
            ->first();

        return view('profile/index',$data);
    }
}