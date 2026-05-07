<?php

namespace App\Controllers\Front;

use App\Controllers\BaseController;
use App\Models\User;
use App\Models\WalletCodeModel;

class CreditController extends BaseController
{
    protected $user;
    protected $walletCode;

    public function __construct()
    {
        $this->user = new User();
        $this->walletCode = new WalletCodeModel();
    }

    /**
     * Affiche la page de créditation du compte
     */
    public function index()
    {
        $userId = session()->get('user_id');
        if (!$userId) {
            return redirect()->to('/auth/login');
        }

        $user = $this->user->find($userId);
        if (!$user) {
            return redirect()->to('/auth/logout');
        }

        return view('front/credit', [
            'user' => (array) $user,
        ]);
    }

    /**
     * Recharge le portefeuille avec un code
     * Endpoint AJAX
     */
    public function recharge()
    {
        if ($this->request->getMethod() !== 'post') {
            return $this->response
                ->setStatusCode(405)
                ->setJSON(['success' => false, 'message' => 'Method not allowed']);
        }

        $userId = session()->get('user_id');
        $code = $this->request->getPost('code');

        if (!$userId || !$code) {
            return $this->response
                ->setStatusCode(400)
                ->setJSON(['success' => false, 'message' => 'Données manquantes']);
        }

        // Vérifier le code
        $wallet = $this->walletCode->where('code', $code)->first();
        if (!$wallet) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON(['success' => false, 'message' => 'Code invalide']);
        }

        if (!$wallet['est_valide']) {
            return $this->response
                ->setStatusCode(400)
                ->setJSON(['success' => false, 'message' => 'Code déjà utilisé']);
        }

        // Consommer le code
        $this->walletCode->update($wallet['id'], [
            'est_valide'     => 0,
            'utilise_par_user_id' => $userId,
            'date_utilisation'    => date('Y-m-d H:i:s')
        ]);

        // Ajouter le montant au solde
        $this->user->addBalance($userId, $wallet['montant']);

        // Récupérer le solde mis à jour
        $updatedUser = $this->user->find($userId);
        $newBalance = (float) ($updatedUser['solde'] ?? 0);

        // Mettre à jour la session
        session()->set('user_solde', $newBalance);

        return $this->response
            ->setJSON([
                'success'  => true,
                'message'  => 'Code validé avec succès',
                'montant'  => $wallet['montant'],
                'solde'    => $newBalance
            ]);
    }
}
