<?php

namespace App\Controllers;

class Login extends BaseController
{
    public function index()
    {
        return view('login');
    }

    public function auth()
    {
        $db = \Config\Database::connect();

        $username = $this->request->getPost('username');
        $password = md5($this->request->getPost('password'));

        $admin = $db->table('admin')
                    ->where('username', $username)
                    ->where('password', $password)
                    ->get()
                    ->getRow();

        if ($admin) {

            session()->set([
                'id_admin' => $admin->id_admin,
                'nama_admin' => $admin->nama_admin,
                'logged_in' => true
            ]);

            return redirect()->to('/dashboard');

        } else {

            return redirect()->to('/login');
        }
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}