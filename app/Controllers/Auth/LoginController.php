<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Models\User;

class LoginController extends BaseController
{
    public function index()
    {
        if (session()->get('user_id')) {
            return redirect()->to('/front/program');
        }

        return view('auth/login');
    }

    public function store()
    {
        $email = trim((string) $this->request->getPost('email'));
        $mdp = (string) $this->request->getPost('mdp');
        $adminCode = trim((string) $this->request->getPost('admin_code'));

        if ($email === '' || $mdp === '') {
            return redirect()->back()->withInput()->with('errors', ['Email et mot de passe requis.']);
        }

        $userModel = new User();
        $user = $userModel->where('email', $email)->first();

        if (! $user || ! password_verify($mdp, (string) $user['mdp'])) {
            return redirect()->back()->withInput()->with('errors', ['Email ou mot de passe incorrect.']);
        }

        if ((string) $user['role'] === 'admin' && $adminCode !== '') {
            if ($adminCode !== env('admin.secret_code', 'ADMIN123SECURE')) {
                return redirect()->back()->withInput()->with('errors', ['Code admin invalide.']);
            }
        }

        session()->set('user_id', (int) $user['id']);
        session()->set('user_role', (string) $user['role']);
        session()->set('user_name', (string) $user['nom']);
        session()->set('user_solde', (float) $user['solde']);

        if ((string) $user['role'] === 'admin') {
            return redirect()->to('/back/dashboard')->with('success', 'Connecte en tant qu\'admin.');
        }

        return redirect()->to('/front/program')->with('success', 'Connecte avec succes.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/auth/login')->with('success', 'Deconnecte avec succes.');
    }
}
