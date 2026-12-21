<?php

namespace App\Imports;

use App\Models\Bank;
use Maatwebsite\Excel\Concerns\ToModel;

class BankImport implements ToModel
{
    public function model(array $row)
    {
        $first = trim((string) ($row[0] ?? ''));
        $second = trim((string) ($row[1] ?? ''));

        // Saltar encabezados
        if (in_array(mb_strtolower($first, 'UTF-8'), ['id', 'nombre', 'banco', 'name'], true)) {
            return null;
        }

        // Soportar archivos con columna ID primero o Nombre en columna 0
        $hasNumericId = is_numeric($first) && $second !== '';
        $name = $hasNumericId ? $second : $first;
        if ($name === '') {
            return null;
        }

        $code = trim((string) ($hasNumericId ? ($row[2] ?? '') : ($row[1] ?? ''))) ?: null;
        $entityType = trim((string) ($hasNumericId ? ($row[3] ?? 'Banco') : ($row[2] ?? 'Banco'))) ?: 'Banco';
        $website = trim((string) ($hasNumericId ? ($row[4] ?? '') : ($row[3] ?? ''))) ?: null;
        $activeRaw = trim((string) ($hasNumericId ? ($row[5] ?? 'Si') : ($row[4] ?? 'Si')));
        $active = in_array($activeRaw, ['Si', 'No'], true) ? $activeRaw : 'Si';
        $description = trim((string) ($hasNumericId ? ($row[6] ?? '') : ($row[5] ?? ''))) ?: null;

        Bank::ensureSchemaReady();
        $slug = Bank::generateUniqueSlug($name);

        $existing = Bank::withTrashed()
            ->whereRaw('LOWER(TRIM(name)) = ?', [mb_strtolower($name, 'UTF-8')])
            ->first();

        if ($existing) {
            if ($existing->trashed()) {
                $existing->restore();
            }
            $existing->update([
                'code' => $code ?? $existing->code,
                'entity_type' => $entityType ?: $existing->entity_type,
                'website' => $website ?? $existing->website,
                'active' => $active,
                'description' => $description ?? $existing->description,
            ]);
            return null;
        }

        return new Bank([
            'name' => $name,
            'slug' => $slug,
            'code' => $code,
            'entity_type' => $entityType,
            'website' => $website,
            'active' => $active,
            'description' => $description,
        ]);
    }
}
