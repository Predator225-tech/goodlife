<?php

namespace App\Controllers\Front;

use App\Controllers\BaseController;
use App\Models\AchatModel;
use App\Models\ProfilModel;
use App\Models\RegimeModel;
use App\Models\SportModel;
use App\Models\TarificationRegimeModel;
use App\Models\User;
use App\Models\WalletCodeModel;

class ProgramController extends BaseController
{
    private function getCurrentUserData(): ?array
    {
        $userId = (int) session()->get('user_id');

        if (! $userId) {
            return null;
        }

        $userModel = new User();
        $profilModel = new ProfilModel();

        $user = $userModel->find($userId);
        $profil = $profilModel->where('user_id', $userId)->first();

        if (! $user || ! $profil) {
            return null;
        }

        return ['user' => $user, 'profil' => $profil];
    }

    public function index()
    {
        $data = $this->getCurrentUserData();

        if (! $data) {
            return redirect()->to('/auth/register')->with('errors', ['Completez votre inscription avant de voir votre programme.']);
        }

        $regimeModel = new RegimeModel();
        $sportModel = new SportModel();
        $tarifModel = new TarificationRegimeModel();
        $profilModel = new ProfilModel();

        $objectifId = (int) $data['profil']['id_objectif'];
        $regime = $regimeModel->suggestByObjectif($objectifId);
        $sport = $sportModel->suggestByObjectif($objectifId);

        $poidsActuel = (float) $data['profil']['poids'];
        $taille = (float) $data['profil']['taille'];
        if ($taille > 3) {
            $taille = $taille / 100;
        }

        if ($objectifId === 1) {
            $poidsCible = $poidsActuel + 4;
        } elseif ($objectifId === 2) {
            $poidsCible = max(45, $poidsActuel - 5);
        } else {
            $poidsCible = 22 * ($taille * $taille);
        }

        $dureeJours = 30;
        $tarif = null;

        if ($regime) {
            $dureeJours = $profilModel->calculerDureeRegime($poidsActuel, $poidsCible, (float) $regime['impact_poids_par_semaine']);
            if ($dureeJours === 0) {
                $dureeJours = 30;
            }
            $tarif = $tarifModel->getBestPriceForDuration((int) $regime['id'], $dureeJours);
        }

        return view('front/program', [
            'user' => $data['user'],
            'profil' => $data['profil'],
            'regime' => $regime,
            'sport' => $sport,
            'tarif' => $tarif,
            'dureeJours' => $dureeJours,
        ]);
    }

    public function rechargeWallet()
    {
        $userId = (int) session()->get('user_id');

        if (! $userId) {
            return $this->response->setStatusCode(401)->setJSON(['success' => false, 'message' => 'Session invalide']);
        }

        $code = trim((string) $this->request->getPost('code'));

        if ($code === '') {
            return $this->response->setStatusCode(422)->setJSON(['success' => false, 'message' => 'Code requis']);
        }

        $walletModel = new WalletCodeModel();
        $userModel = new User();

        $montant = $walletModel->consumeCode($code, $userId);

        if ($montant === null) {
            return $this->response->setStatusCode(422)->setJSON(['success' => false, 'message' => 'Code invalide ou deja utilise']);
        }

        $userModel->addBalance($userId, $montant);
        $user = $userModel->find($userId);

        // Mettre à jour la session
        session()->set('user_solde', (float) $user['solde']);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Recharge effectuee',
            'montant' => $montant,
            'solde' => (float) $user['solde'],
        ]);
    }

    public function buyGold()
    {
        $userId = (int) session()->get('user_id');

        if (! $userId) {
            return redirect()->to('/auth/register');
        }

        $goldPrice = 20000;

        $userModel = new User();
        $achatModel = new AchatModel();

        $user = $userModel->find($userId);

        if (! $user || (float) $user['solde'] < $goldPrice) {
            return redirect()->back()->with('errors', ['Solde insuffisant pour activer Gold.']);
        }

        $userModel->deductBalance($userId, $goldPrice);
        $userModel->activateGold($userId);

        $achatModel->insert([
            'user_id' => $userId,
            'type' => 'gold',
            'montant_paye' => $goldPrice,
            'remise_appliquee' => 0,
        ]);

        // Mettre à jour la session
        $updatedUser = $userModel->find($userId);
        session()->set('user_solde', (float) $updatedUser['solde']);

        return redirect()->back()->with('success', 'Statut Gold active. Vous beneficiez de 15% de remise.');
    }

    public function exportPdf()
    {
        $data = $this->getCurrentUserData();

        if (! $data) {
            return redirect()->to('/auth/register');
        }

        $content = "Programme CommeJ\'aime\n";
        $content .= 'Client: ' . $data['user']['nom'] . "\n";
        $content .= 'IMC initial: ' . $data['profil']['imc_initial'] . "\n";
        $content .= 'Objectif ID: ' . $data['profil']['id_objectif'] . "\n";
        $content .= 'Date: ' . date('Y-m-d') . "\n";

        $pdf = "%PDF-1.1\n";
        $pdf .= "1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n";
        $pdf .= "2 0 obj<</Type/Pages/Count 1/Kids[3 0 R]>>endobj\n";
        $pdf .= "3 0 obj<</Type/Page/Parent 2 0 R/MediaBox[0 0 595 842]/Contents 4 0 R/Resources<</Font<</F1 5 0 R>>>>>>endobj\n";
        $stream = "BT /F1 12 Tf 50 780 Td (" . str_replace(['\\', '(', ')', "\n"], ['\\\\', '\\(', '\\)', ') Tj T* ('], $content) . ") Tj ET";
        $length = strlen($stream);
        $pdf .= "4 0 obj<</Length {$length}>>stream\n{$stream}\nendstream endobj\n";
        $pdf .= "5 0 obj<</Type/Font/Subtype/Type1/BaseFont/Helvetica>>endobj\n";
        $xrefPosition = strlen($pdf);
        $pdf .= "xref\n0 6\n0000000000 65535 f \n";
        $offsets = [0];
        preg_match_all('/(\\d+) 0 obj/', $pdf, $matches, PREG_OFFSET_CAPTURE);
        foreach ($matches[0] as $match) {
            $offsets[] = $match[1];
        }
        for ($i = 1; $i <= 5; $i++) {
            $off = $offsets[$i] ?? 0;
            $pdf .= sprintf('%010d 00000 n ', $off) . "\n";
        }
        $pdf .= "trailer<</Size 6/Root 1 0 R>>\nstartxref\n{$xrefPosition}\n%%EOF";

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="programme.pdf"')
            ->setBody($pdf);
    }
}