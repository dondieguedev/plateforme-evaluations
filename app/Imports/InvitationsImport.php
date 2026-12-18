<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

/**
 * Lit un fichier Excel/CSV et extrait les emails.
 *
 * Formats acceptés (avec ou sans ligne d'en-tête) :
 *   - Colonne "email"  → détectée automatiquement via l'en-tête
 *   - Colonne "Email"  → idem (WithHeadingRow normalise en minuscules)
 *   - Colonne A sans en-tête → chaque cellule de la première colonne
 */
class InvitationsImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
{
    /** @var array<string> */
    private array $emails = [];

    public function collection(Collection $rows): void
    {
        foreach ($rows as $row) {
            // Cherche une colonne "email" (WithHeadingRow met les clés en snake_case minuscules)
            $email = $row['email'] ?? $row['e_mail'] ?? $row[array_key_first($row->toArray())] ?? null;

            if ($email && filter_var(trim($email), FILTER_VALIDATE_EMAIL)) {
                $this->emails[] = strtolower(trim($email));
            }
        }
    }

    /** @return array<string> */
    public function getEmails(): array
    {
        return array_values(array_unique($this->emails));
    }
}
