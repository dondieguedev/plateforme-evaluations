<?php

namespace App\Imports;

use Maatwebsite\Excel\Facades\Excel;

/**
 * Extraction intelligente des emails d'un fichier Excel / CSV.
 *
 * Aucun format imposé :
 *   - pas besoin de colonne "email" ni d'en-tête
 *   - toutes les feuilles, lignes et colonnes sont analysées
 *   - plusieurs emails possibles dans une même cellule (; , espace, retour ligne)
 *   - gère "mailto:", espaces parasites, majuscules
 *   - doublons supprimés, chaque adresse validée
 */
class InvitationsImport
{
    private const EMAIL_REGEX = '/[A-Z0-9._%+\-]+@[A-Z0-9](?:[A-Z0-9\-]*[A-Z0-9])?(?:\.[A-Z0-9](?:[A-Z0-9\-]*[A-Z0-9])?)*\.[A-Z]{2,}/i';

    /**
     * @param  \Illuminate\Http\UploadedFile|string  $file
     * @return array<string> emails uniques, en minuscules
     */
    public static function extract($file): array
    {
        // toArray() lit toutes les feuilles : [feuille][ligne][colonne]
        $sheets = Excel::toArray(new \stdClass(), $file);

        $emails = [];

        foreach ($sheets as $rows) {
            foreach ($rows as $row) {
                foreach ($row as $cell) {
                    if ($cell === null || $cell === '' || is_bool($cell)) {
                        continue;
                    }

                    // Les nombres (téléphones, etc.) ne sont pas des emails
                    if (is_int($cell) || is_float($cell)) {
                        continue;
                    }

                    $text = (string) $cell;

                    // Pas de "@" => rien à chercher
                    if (strpos($text, '@') === false) {
                        continue;
                    }

                    // Espaces insécables et caractères invisibles
                    $text = preg_replace('/[\x{00A0}\x{200B}\x{FEFF}]/u', ' ', $text);

                    if (preg_match_all(self::EMAIL_REGEX, $text, $matches)) {
                        foreach ($matches[0] as $candidate) {
                            $email = strtolower(trim($candidate, " \t\n\r\0\x0B.,;:<>()[]'\""));

                            if (strlen($email) <= 255 && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                                $emails[$email] = true; // clé = déduplication
                            }
                        }
                    }
                }
            }
        }

        return array_keys($emails);
    }
}