<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\User;

class UserController extends BaseController
{
    public function index()
    {
        return view('form');
    }

    public function register()
    {
        $postData = [
            'nom'   => trim((string) $this->request->getPost('nom')),
            'email' => trim((string) $this->request->getPost('email')),
            'genre' => $this->request->getPost('genre'),
            'mdp'   => (string) $this->request->getPost('mdp'),
        ];

        $rules = [
            'nom'   => 'required|min_length[3]',
            'email' => 'required|valid_email',
            'genre' => 'required|in_list[M,F]',
            'mdp'   => 'required|min_length[6]',
        ];

        if (! $this->validateData($postData, $rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = new User();
        $data = [
            'nom'   => $postData['nom'],
            'email' => $postData['email'],
            'genre' => $postData['genre'],
            'mdp'   => password_hash($postData['mdp'], PASSWORD_BCRYPT),
        ];

        $result = $user->insertUser($data);

        if ($result === false) {
            return redirect()->back()->withInput()->with('errors', $user->errors());
        }

        session()->set('user_id', $result);

        return redirect()->to('/health_form')->with('success', 'Compte créé avec succès !');
    }
}
