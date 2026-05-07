<?php

namespace App\Models;

use CodeIgniter\Model;

class TarificationRegimeModel extends Model
{
    protected $table = 'tarifications_regime';
    protected $primaryKey = 'id';
    protected $allowedFields = ['regime_id', 'duree_jours', 'prix_total'];

    public function getBestPriceForDuration(int $regimeId, int $dureeJours): ?array
    {
        $tarifs = $this->where('regime_id', $regimeId)->findAll();

        if ($tarifs === []) {
            return null;
        }

        usort($tarifs, static function (array $left, array $right) use ($dureeJours): int {
            $leftDistance = abs((int) $left['duree_jours'] - $dureeJours);
            $rightDistance = abs((int) $right['duree_jours'] - $dureeJours);

            if ($leftDistance === $rightDistance) {
                return (int) $left['duree_jours'] <=> (int) $right['duree_jours'];
            }

            return $leftDistance <=> $rightDistance;
        });

        return $tarifs[0];
    }
}
