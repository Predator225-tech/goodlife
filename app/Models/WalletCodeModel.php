<?php

namespace App\Models;

use CodeIgniter\Model;

class WalletCodeModel extends Model
{
    protected $table = 'wallet_codes';
    protected $primaryKey = 'id';
    protected $allowedFields = ['code', 'montant', 'est_valide', 'utilise_par_user_id', 'date_utilisation'];

    public function consumeCode(string $code, int $userId): ?float
    {
        $walletCode = $this->where('code', $code)->where('est_valide', 1)->first();

        if (! $walletCode) {
            return null;
        }

        $this->update((int) $walletCode['id'], [
            'est_valide' => 0,
            'utilise_par_user_id' => $userId,
            'date_utilisation' => date('Y-m-d H:i:s'),
        ]);

        return (float) $walletCode['montant'];
    }
}
