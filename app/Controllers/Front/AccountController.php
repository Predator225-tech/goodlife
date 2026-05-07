<?php

namespace App\Controllers\Front;

use App\Controllers\BaseController;
use App\Models\ProfilModel;
use App\Models\User;

class AccountController extends BaseController
{
    public function index()
    {
        $userId = (int) session()->get('user_id');

        if (! $userId) {
            return redirect()->to('/auth/login');
        }

        $userModel = new User();
        $profilModel = new ProfilModel();

        $user = $userModel->find($userId);
        $profil = $profilModel->where('user_id', $userId)->first();

        if (! $user) {
            return redirect()->to('/auth/login');
        }

        // Mettre à jour le solde en session (au cas où il aurait changé)
        session()->set('user_solde', (float) $user['solde']);

        return view('front/account', [
            'user' => $user,
            'profil' => $profil,
        ]);
    }

    public function updateNom()
    {
        $userId = (int) session()->get('user_id');
        $nom = trim((string) $this->request->getPost('nom'));

        if ($nom === '') {
            return redirect()->back()->with('errors', ['Nom requis.']);
        }

        $userModel = new User();
        $userModel->update($userId, ['nom' => $nom]);

        session()->set('user_name', $nom);

        return redirect()->back()->with('success', 'Nom mis a jour.');
    }
}
