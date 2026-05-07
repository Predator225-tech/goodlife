<?php

namespace App\Controllers\Back;

use App\Controllers\BaseController;
use App\Models\RegimeModel;

class RegimeController extends BaseController
{
    public function index()
    {
        $model = new RegimeModel();
        return view('back/regimes', ['regimes' => $model->findAll()]);
    }

    public function create()
    {
        $model = new RegimeModel();

        $data = [
            'nom' => trim((string) $this->request->getPost('nom')),
            'p_viande' => (float) $this->request->getPost('p_viande'),
            'p_poisson' => (float) $this->request->getPost('p_poisson'),
            'p_volaille' => (float) $this->request->getPost('p_volaille'),
            'impact_poids_par_semaine' => (float) $this->request->getPost('impact_poids_par_semaine'),
        ];

        $sum = $data['p_viande'] + $data['p_poisson'] + $data['p_volaille'];
        if (abs($sum - 100.0) > 0.01) {
            return redirect()->back()->with('errors', ['La somme des pourcentages doit etre egale a 100.']);
        }

        $model->insert($data);
        return redirect()->back()->with('success', 'Regime ajoute.');
    }

    public function delete(int $id)
    {
        $model = new RegimeModel();
        $model->delete($id);
        return redirect()->back()->with('success', 'Regime supprime.');
    }
}
