<?php

namespace App\Models;

use CodeIgniter\Model;

class AchatModel extends Model
{
    protected $table = 'achats';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_id',
        'regime_id',
        'sport_id',
        'type',
        'duree_jours',
        'montant_paye',
        'remise_appliquee',
    ];
}
