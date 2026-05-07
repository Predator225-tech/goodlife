<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProfilModel;

class ProfilController extends BaseController
{
    public function index()
    {
        $objectifModel = new \App\Models\ObjectifModel();
        $data['objectifs'] = $objectifModel->getAllObjectif();
        return view('health_form', $data);
    }
    public function save()
    {
        // 1. Récupérer l'ID de l'utilisateur en session (stocké lors de l'étape 1)
        $userId = session()->get('user_id');

        if (! $userId) {
            return redirect()->to('/')->with('errors', ['Vous devez d\'abord créer un compte avant de compléter le profil.']);
        }


        // 2. Préparation des données (alignées sur la table `user_details`)
        $postData = [
            'user_id'      => $userId,
            'taille'       => (float) $this->request->getPost('taille'),
            'poids'        => (float) $this->request->getPost('poids'),
            'id_objectif'  => (int) $this->request->getPost('objectif'),
        ];

        // 3. Règles de validation alignées sur les clés de $postData
        $rules = [
            'taille'       => 'required|decimal|greater_than[0]',
            'poids'        => 'required|decimal|greater_than[0]',
            'id_objectif'  => 'required|integer|greater_than[0]'
        ];

        if (! $this->validateData($postData, $rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $profilModel = new \App\Models\ProfilModel();

        // 4. Calcul de l'IMC avant insertion
        $postData['imc_initial'] = $profilModel->CalculerIMC($postData['taille'], $postData['poids']);

        // 5. Insertion
        $profilModel->insertProfil($postData);

        // Redirection vers le dashboard après la 2ème page d'inscription
        return redirect()->to('/')->with('success', 'Profil complété avec succès !');
    }
}
