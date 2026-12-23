<?php

namespace App\Controllers;

use App\Models\UserModel;

class Password extends BaseController
{
    public function index()
    {
        return view('password', ['errors' => session('errors') ?? []]);
    }

    public function update()
    {
        $rules = [
            'new_password' => [
                'rules'  => 'required|min_length[8]|max_length[72]',
                'errors' => [
                    'required'   => 'New password is required.',
                    'min_length' => 'New password cannot be less than 8 characters.',
                    'max_length' => 'New password cannot be more than 72 characters.',
                ],
            ],
            'confirm_password' => [
                'rules'  => 'required|min_length[8]|matches[new_password]',
                'errors' => [
                    'required'   => 'Confirm password is required.',
                    'min_length' => 'Confirm password cannot be less than 8 characters.',
                    'matches'    => 'New password and confirm password do not match.',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('password')->with('errors', $this->validator->getErrors());
        }

        (new UserModel())->update(session('user_id'), [
            'password' => password_hash((string) $this->request->getPost('new_password'), PASSWORD_DEFAULT),
        ]);

        return redirect()->to('password')->with('success', 'Password changed successfully.');
    }
}
