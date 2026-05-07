<?php

namespace App\Models;

use CodeIgniter\Model;

class RegimeModel extends Model
{
    protected $table = 'regimes';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nom', 'p_viande', 'p_poisson', 'p_volaille', 'impact_poids_par_semaine'];

    public function suggestByObjectif(int $objectifId): ?array
    {
        if ($objectifId === 1) {
            return $this->where('impact_poids_par_semaine >', 0)->orderBy('impact_poids_par_semaine', 'DESC')->first();
        }

        if ($objectifId === 2) {
            return $this->where('impact_poids_par_semaine <', 0)->orderBy('impact_poids_par_semaine', 'ASC')->first();
        }

        return $this->orderBy('ABS(impact_poids_par_semaine)', 'ASC', false)->first();
    }
}
