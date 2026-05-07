<?php

namespace App\Controllers\Front;

use App\Controllers\BaseController;
use App\Models\ObjectifModel;
use App\Models\ProfilModel;

class HealthController extends BaseController
{
    public function index()
    {
        if (! session()->get('user_id')) {
            return redirect()->to('/auth/register')->with('errors', ['Veuillez creer un compte avant de continuer.']);
        }

        $objectifModel = new ObjectifModel();
        return view('front/health', ['objectifs' => $objectifModel->getAllObjectif()]);
    }

    public function computeImc()
    {
        $taille = (float) $this->request->getPost('taille');
        $poids = (float) $this->request->getPost('poids');

        $profilModel = new ProfilModel();

        try {
            $imc = $profilModel->calculerIMC($taille, $poids);
        } catch (\InvalidArgumentException $e) {
            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'message' => $e->getMessage(),
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'imc' => $imc,
        ]);
    }

    public function save()
    {
        $userId = (int) session()->get('user_id');

        if (! $userId) {
            return redirect()->to('/auth/register')->with('errors', ['Session invalide, veuillez recommencer.']);
        }

        $postData = [
            'user_id'     => $userId,
            'taille'      => (float) $this->request->getPost('taille'),
            'poids'       => (float) $this->request->getPost('poids'),
            'id_objectif' => (int) $this->request->getPost('id_objectif'),
        ];

        $rules = [
            'taille'      => 'required|decimal|greater_than[0]',
            'poids'       => 'required|decimal|greater_than[0]',
            'id_objectif' => 'required|integer|greater_than[0]',
        ];

        if (! $this->validateData($postData, $rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $profilModel = new ProfilModel();

        $postData['imc_initial'] = $profilModel->calculerIMC($postData['taille'], $postData['poids']);

        $existing = $profilModel->where('user_id', $userId)->first();

        if ($existing) {
            $profilModel->update((int) $existing['id'], $postData);
        } else {
            $profilModel->insertProfil($postData);
        }

        return redirect()->to('/front/program')->with('success', 'Profil sante enregistre.');
    }
}
