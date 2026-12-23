<?php

namespace App\Controllers;

use App\Models\RecordModel;

class Records extends BaseController
{
    public function index()
    {
        $name   = trim((string) $this->request->getGet('name'));
        $gender = (string) $this->request->getGet('gender');
        $sort   = (string) $this->request->getGet('sort');

        return view('records/index', [
            'records' => (new RecordModel())->search($name, $gender, $sort),
            'name'    => $name,
            'gender'  => $gender,
            'sort'    => $sort,
        ]);
    }

    public function add()
    {
        return view('records/add', ['errors' => session('errors') ?? []]);
    }

    public function save()
    {
        $rules = [
            'name' => [
                'rules'  => 'required|max_length[20]',
                'errors' => [
                    'required'   => 'Name is required.',
                    'max_length' => 'Name cannot be more than 20 characters.',
                ],
            ],
            'phone' => [
                'rules'  => 'required|is_natural|min_length[8]|max_length[15]',
                'errors' => [
                    'required'   => 'Phone is required.',
                    'is_natural' => 'Phone must contain numbers only.',
                    'min_length' => 'Phone cannot be less than 8 characters.',
                    'max_length' => 'Phone cannot be more than 15 characters.',
                ],
            ],
            'email' => [
                'rules'  => 'required|valid_email|max_length[50]',
                'errors' => [
                    'required'    => 'Email is required.',
                    'valid_email' => 'Email format is not valid.',
                    'max_length'  => 'Email cannot be more than 50 characters.',
                ],
            ],
            'state' => [
                'rules'  => 'required|in_list[' . implode(',', RecordModel::STATES) . ']',
                'errors' => [
                    'required' => 'State is required.',
                    'in_list'  => 'Please choose a state from the list.',
                ],
            ],
            'gender' => [
                'rules'  => 'required|in_list[' . implode(',', RecordModel::GENDERS) . ']',
                'errors' => [
                    'required' => 'Gender is required.',
                    'in_list'  => 'Please choose Male or Female.',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('records/add')->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        (new RecordModel())->insert($this->validator->getValidated());

        return redirect()->to('records')->with('success', 'Record added successfully.');
    }

    public function delete(int $id)
    {
        $model = new RecordModel();

        if ($model->find($id) === null) {
            return redirect()->to('records')->with('error', 'Record not found.');
        }

        $model->delete($id);

        return redirect()->to('records')->with('success', 'Record deleted successfully.');
    }
}
