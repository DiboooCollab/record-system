<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->has('user_id')) {
            return redirect()->to('records');
        }

        return view('login');
    }

    public function login()
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        $user = (new UserModel())->where('username', $username)->first();

        if ($user === null || ! password_verify($password, $user['password'])) {
            return redirect()->to('/')->withInput()->with('error', 'Invalid username or password.');
        }

        session()->regenerate();
        session()->set(['user_id' => $user['id'], 'username' => $user['username']]);

        return redirect()->to('records')->with('success', 'Login successful.');
    }

    public function logout()
    {
        session()->remove(['user_id', 'username']);
        session()->regenerate(true);

        return redirect()->to('/')->with('success', 'You have logged out.');
    }
}
