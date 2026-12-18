<?php

namespace App\Imports;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\RichText\RichText;

/**
 * Extraction intelligente des emails d'un fichier Excel / CSV.
 *
 * Aucun format imposé :
 *   - pas besoin de colonne "email" ni d'en-tête
 *   - toutes les feuilles, lignes et colonnes sont analysées
 *   - plusieurs emails possibles dans une même cellule
 *   - doublons supprimés, chaque adresse validée
 */
class InvitationsImport
{
    private const EMAIL_REGEX = '/[A-Z0-9._%+\-]+@[A-Z0-9](?:[A-Z0-9\-]*[A-Z0-9])?(?:\.[A-Z0-9](?:[A-Z0-9\-]*[A-Z0-9])?)*\.[A-Z]{2,}/i';

    /**
     * @param  \Illuminate\Http\UploadedFile  $file
     * @return array<string> emails uniques, en minuscules
     */
    public static function extract($file): array
    {
        $path = $file->getRealPath();
        $ext  = strtolower($file->getClientOriginalExtension());

        // CSV / TXT : on lit le texte brut, c'est le plus fiable
        if (in_array($ext, ['csv', 'txt'], true)) {
            $content = file_get_contents($path);

            // Encodage : si ce n'est pas de l'UTF-8, on convertit
            if (! mb_check_encoding($content, 'UTF-8')) {
                $content = mb_convert_encoding($content, 'UTF-8', 'Windows-1252');
            }

            return self::findEmails([$content]);
        }

        // XLSX / XLS : lecture directe avec PhpSpreadsheet
        $readerType = $ext === 'xls' ? 'Xls' : 'Xlsx';

        try {
            $reader = IOFactory::createReader($readerType);
            $reader->setReadDataOnly(true);
            $spreadsheet = $reader->load($path);
        } catch (\Throwable $e) {
            // Dernier essai : détection automatique du format
            $reader = IOFactory::createReaderForFile($path);
            $reader->setReadDataOnly(true);
            $spreadsheet = $reader->load($path);
        }

        $texts = [];

        foreach ($spreadsheet->getWorksheetIterator() as $sheet) {
            foreach ($sheet->getRowIterator() as $row) {
                $cells = $row->getCellIterator();
                $cells->setIterateOnlyExistingCells(true);

                foreach ($cells as $cell) {
                    $value = $cell->getValue();

                    if ($value instanceof RichText) {
                        $value = $value->getPlainText();
                    }

                    // Les nombres (téléphones, etc.) ne sont pas des emails
                    if (is_string($value) && strpos($value, '@') !== false) {
                        $texts[] = $value;
                    }
                }
            }
        }

        $spreadsheet->disconnectWorksheets();
        unset($spreadsheet);

        return self::findEmails($texts);
    }

    /**
     * Cherche les emails dans une liste de textes.
     *
     * @param  array<string>  $texts
     * @return array<string>
     */
    private static function findEmails(array $texts): array
    {
        $emails = [];

        foreach ($texts as $text) {
            // Espaces insécables et caractères invisibles
            $text = preg_replace('/[\x{00A0}\x{200B}\x{FEFF}]/u', ' ', $text) ?? $text;

            if (preg_match_all(self::EMAIL_REGEX, $text, $matches)) {
                foreach ($matches[0] as $candidate) {
                    $email = strtolower(trim($candidate, " \t\n\r\0\x0B.,;:<>()[]'\""));

                    if (strlen($email) <= 255 && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $emails[$email] = true; // clé = déduplication
                    }
                }
            }
        }

        return array_keys($emails);
    }
}