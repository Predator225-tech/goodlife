<?php

namespace App\Models;

use CodeIgniter\Model;

class ProfilModel extends Model
{
    protected $table = 'profils';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'taille', 'poids', 'imc_initial', 'id_objectif'];
    protected $validationRules = [
        'user_id'    => 'required|integer',
        'taille'     => 'required|decimal',
        'poids'      => 'required|decimal',
        'imc_initial'=> 'required|decimal',
        'id_objectif'=> 'required|integer'
    ];

    public function insertProfil($data)
    {
        return $this->insert($data);
    }
    public function calculerIMC(float $taille, float $poids): float
    {
        if ($taille <= 0 || $poids <= 0) {
            throw new \InvalidArgumentException('Taille et poids doivent être supérieurs à zéro.');
        }

        if ($taille > 3) {
            $taille /= 100;
        }
        return round($poids / ($taille * $taille), 2);
    }

    public function calculerDureeRegime(float $poidsActuel, float $poidsCible, float $impactParSemaine): int
    {
        if ($impactParSemaine == 0.0) {
            return 0;
        }

        $delta = $poidsCible - $poidsActuel;

        if (($delta > 0 && $impactParSemaine < 0) || ($delta < 0 && $impactParSemaine > 0)) {
            return 0;
        }

        $semaines = abs($delta / $impactParSemaine);
        return max(7, (int) ceil($semaines * 7));
    }
}
