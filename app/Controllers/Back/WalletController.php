<?php

namespace App\Controllers\Back;

use App\Controllers\BaseController;
use App\Models\WalletCodeModel;

class WalletController extends BaseController
{
    public function index()
    {
        $walletModel = new WalletCodeModel();

        return view('back/wallet', [
            'codes' => $walletModel->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function create()
    {
        $walletModel = new WalletCodeModel();

        $walletModel->insert([
            'code' => trim((string) $this->request->getPost('code')),
            'montant' => (float) $this->request->getPost('montant'),
            'est_valide' => 1,
        ]);

        return redirect()->back()->with('success', 'Code wallet ajoute.');
    }
}
