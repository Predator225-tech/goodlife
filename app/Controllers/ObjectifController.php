<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ObjectifModel;

class ObjectifController extends BaseController
{
    public function index()
    {
        $obj = new ObjectifModel();
        $objectifs = $obj->getAllObjectif();

        return view('health_form', ['objectifs' => $objectifs]);
    }
    public function save()
    {
        $postData = [
            'taille' => (float) $this->request->getPost('taille'),
            'poids'  => (float) $this->request->getPost('poids'),
            'objectif_id' => (int) $this->request->getPost('objectif')
        ];

        $rules = [
            'taille' => 'required|decimal|greater_than[0]',
            'poids'  => 'required|decimal|greater_than[0]',
            'objectif_id' => 'required|integer|greater_than[0]'
        ];

        if (! $this->validateData($postData, $rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Ici, vous pouvez enregistrer les données dans la base de données ou effectuer d'autres actions nécessaires

        return redirect()->back()->with('success', 'Données enregistrées avec succès !');
    }
    
}
