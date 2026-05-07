<?php

namespace App\Controllers\Front;

use App\Controllers\BaseController;
use App\Models\AchatModel;
use App\Models\ProfilModel;
use App\Models\RegimeModel;
use App\Models\SportModel;
use App\Models\TarificationRegimeModel;
use App\Models\User;
use Dompdf\Dompdf;

class ProgramControllerV2 extends BaseController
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

    public function exportPdfAdvanced()
    {
        $data = $this->getCurrentUserData();

        if (! $data) {
            return redirect()->to('/auth/login');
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

        $objectifLibelle = match ($objectifId) {
            1 => 'Augmenter son poids',
            2 => 'Reduire son poids',
            3 => 'Atteindre son IMC ideal',
            default => 'Inconnu',
        };

        $composition = $regime ? ((string) $regime['p_viande'] . '% / ' . (string) $regime['p_poisson'] . '% / ' . (string) $regime['p_volaille'] . '%') : 'N/A';
        $prix = number_format((float) ($tarif['prix_total'] ?? 0), 0, ',', ' ');

        // Generate simple but professional PDF
        $pdf = $this->generatePDF(
            $data['user']['nom'],
            $data['user']['email'],
            $data['profil']['taille'],
            $data['profil']['poids'],
            $data['profil']['imc_initial'],
            $objectifLibelle,
            $regime['nom'] ?? 'N/A',
            $composition,
            $sport['nom'] ?? 'N/A',
            $dureeJours,
            $prix
        );

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="programme_' . date('Ymd_His') . '.pdf"')
            ->setBody($pdf);
    }

    private function generatePDF(
        string $nom,
        string $email,
        float $taille,
        float $poids,
        float $imc,
        string $objectif,
        string $regime,
        string $composition,
        string $sport,
        int $duree,
        string $prix
    ): string {
        // Raw PDF generation (compatible with all PHP versions, no external dependencies)
        $content = "PROGRAMME COMMEJJAIME\n\n";
        $content .= "Date: " . date('d/m/Y H:i:s') . "\n\n";
        $content .= "=== INFORMATIONS CLIENT ===\n";
        $content .= "Nom: $nom\n";
        $content .= "Email: $email\n\n";

        $content .= "=== PROFIL DE SANTE ===\n";
        $content .= "Taille: $taille cm\n";
        $content .= "Poids: $poids kg\n";
        $content .= "IMC: $imc\n";
        $content .= "Objectif: $objectif\n\n";

        $content .= "=== PROGRAMME RECOMMANDE ===\n";
        $content .= "Regime: $regime\n";
        $content .= "Composition (Viande/Poisson/Volaille): $composition\n";
        $content .= "Sport Conseille: $sport\n";
        $content .= "Duree Estimee: $duree jours\n";
        $content .= "Prix: $prix Ar\n\n";

        $content .= "=== CONDITIONS D'UTILISATION ===\n";
        $content .= "Ce programme est personnalise selon votre profil.\n";
        $content .= "Consultez les articles de regime et sport sur notre plate-forme.\n";
        $content .= "CommeJjaime - Service de gestion de regime alimentaire\n";

        return $this->createPdfContent($content);
    }

    private function createPdfContent(string $text): string
    {
        // Simple PDF text format using basic PDF structure
        $lines = explode("\n", $text);
        $y = 750;
        $pageHeight = 842;
        $margin = 50;

        $stream = "BT /F1 11 Tf $margin $y Td\n";

        foreach ($lines as $line) {
            if ($y < $margin + 50) {
                $stream .= "ET\nQ\nendstream endobj\n";
                // New page (simplified, we'll just keep adding to one page for now)
                $y = $pageHeight - $margin;
                $stream .= "BT /F1 11 Tf $margin $y Td\n";
            }

            $escapedLine = str_replace(['\\', '(', ')', "\t"], ['\\\\', '\\(', '\\)', '    '], substr($line, 0, 100));
            $stream .= "($escapedLine) Tj T*\n";
            $y -= 15;
        }

        $stream .= "ET";

        $length = strlen($stream);

        $pdf = "%PDF-1.4\n";
        $pdf .= "1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n";
        $pdf .= "2 0 obj<</Type/Pages/Count 1/Kids[3 0 R]>>endobj\n";
        $pdf .= "3 0 obj<</Type/Page/Parent 2 0 R/MediaBox[0 0 595 842]/Contents 4 0 R/Resources<</Font<</F1 5 0 R>>>>>>endobj\n";
        $pdf .= "4 0 obj<</Length $length>>stream\n$stream\nendstream endobj\n";
        $pdf .= "5 0 obj<</Type/Font/Subtype/Type1/BaseFont/Helvetica>>endobj\n";

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 6\n0000000000 65535 f\n";

        preg_match_all('/(\\d+) 0 obj/', substr($pdf, 0, $xrefOffset), $matches, PREG_OFFSET_CAPTURE);

        $offsets = [];
        foreach ($matches[0] as $match) {
            $offsets[] = $match[1];
        }

        for ($i = 1; $i <= 5; $i++) {
            $offset = $offsets[$i - 1] ?? 0;
            $pdf .= sprintf('%010d 00000 n', $offset) . " \n";
        }

        $pdf .= "trailer<</Size 6/Root 1 0 R>>\nstartxref\n$xrefOffset\n%%EOF";

        return $pdf;
    }
}
