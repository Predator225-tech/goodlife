<?php

namespace App\Models;

use CodeIgniter\Model;

class SportModel extends Model
{
    protected $table = 'sports';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nom', 'calories_burn_index'];

    public function suggestByObjectif(int $objectifId): ?array
    {
        if ($objectifId === 1) {
            return $this->orderBy('calories_burn_index', 'ASC')->first();
        }

        return $this->orderBy('calories_burn_index', 'DESC')->first();
    }
}
