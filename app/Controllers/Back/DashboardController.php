<?php

namespace App\Controllers\Back;

use App\Controllers\BaseController;

class DashboardController extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        $stats = [
            'users_total' => (int) $db->table('users')->countAllResults(),
            'users_gold' => (int) $db->table('users')->where('est_gold', 1)->countAllResults(),
            'regimes_total' => (int) $db->table('regimes')->countAllResults(),
            'sports_total' => (int) $db->table('sports')->countAllResults(),
            'wallet_used' => (int) $db->table('wallet_codes')->where('est_valide', 0)->countAllResults(),
            'total_achats' => (float) ($db->table('achats')->selectSum('montant_paye')->get()->getRowArray()['montant_paye'] ?? 0),
        ];

        return view('back/dashboard', ['stats' => $stats]);
    }
}
