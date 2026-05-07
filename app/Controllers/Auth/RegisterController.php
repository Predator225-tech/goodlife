<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Models\User;

class RegisterController extends BaseController
{
    public function index()
    {
        return view('auth/register');
    }

    public function store()
    {
        $postData = [
            'nom'   => trim((string) $this->request->getPost('nom')),
            'email' => trim((string) $this->request->getPost('email')),
            'genre' => (string) $this->request->getPost('genre'),
            'mdp'   => (string) $this->request->getPost('mdp'),
        ];

        $rules = [
            'nom'   => 'required|min_length[3]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'genre' => 'required|in_list[M,F]',
            'mdp'   => 'required|min_length[6]',
        ];

        if (! $this->validateData($postData, $rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new User();

        $userId = $userModel->insertUser([
            'nom'      => $postData['nom'],
            'email'    => $postData['email'],
            'genre'    => $postData['genre'],
            'mdp'      => password_hash($postData['mdp'], PASSWORD_BCRYPT),
            'role'     => 'user',
            'est_gold' => 0,
            'solde'    => 0,
        ]);

        if (! $userId) {
            return redirect()->back()->withInput()->with('errors', $userModel->errors());
        }

        session()->set('user_id', $userId);
        session()->set('user_role', 'user');
        session()->set('user_name', $postData['nom']);
        session()->set('user_solde', 0.0);

        return redirect()->to('/front/health')->with('success', 'Compte cree avec succes. Completez votre profil de sante.');
    }
}
