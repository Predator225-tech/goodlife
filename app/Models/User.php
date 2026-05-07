<?php
namespace App\Models;
use CodeIgniter\Model;

class User extends Model
{

    protected $table = "users";
    protected $primaryKey = 'id';
    protected $allowedFields = ['nom', 'email', 'genre', 'mdp', 'solde', 'est_gold', 'role'];
    protected $validationRules = [
        'nom'   => 'required|min_length[3]',
        'email' => 'required|valid_email|is_unique[users.email]',
        'genre' => 'required|in_list[M,F]',
        'mdp'   => 'required|min_length[6]'
    ];
    public function insertUser($data)
    {
        return $this->insert($data);
    }

    public function addBalance(int $userId, float $amount): bool
    {
        $amount = (float) $amount;
        return $this->where('id', $userId)->set('solde', 'solde + ' . $amount, false)->update();
    }

    public function deductBalance(int $userId, float $amount): bool
    {
        $amount = (float) $amount;
        return $this->where('id', $userId)->where('solde >=', $amount)->set('solde', 'solde - ' . $amount, false)->update();
    }

    public function activateGold(int $userId): bool
    {
        return $this->update($userId, ['est_gold' => 1]);
    }
}
