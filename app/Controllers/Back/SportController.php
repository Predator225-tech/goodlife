<?php

namespace App\Controllers\Back;

use App\Controllers\BaseController;
use App\Models\SportModel;

class SportController extends BaseController
{
    public function index()
    {
        $model = new SportModel();
        return view('back/sports', ['sports' => $model->findAll()]);
    }

    public function create()
    {
        $model = new SportModel();

        $model->insert([
            'nom' => trim((string) $this->request->getPost('nom')),
            'calories_burn_index' => (int) $this->request->getPost('calories_burn_index'),
        ]);

        return redirect()->back()->with('success', 'Sport ajoute.');
    }

    public function delete(int $id)
    {
        $model = new SportModel();
        $model->delete($id);
        return redirect()->back()->with('success', 'Sport supprime.');
    }
}
