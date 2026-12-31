<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use RuntimeException;

/** Synchronizes the 330 pourashavas into the shared union/area location level. */
class PourashavaLocations
{
    public static function sync(): int
    {
        $path = database_path('data/bd_pourashavas.json');
        $payload = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
        $records = $payload['records'] ?? [];
        if (! is_array($records) || $records === []) {
            return 0;
        }

        $parents = DB::table('upazilas as u')
            ->join('districts as d', 'd.id', '=', 'u.district_id')
            ->get(['u.id', 'u.name_en as upazila_en', 'd.name_en as district_en']);
        // A fresh install runs migrations before GeoFullSeeder creates the location rows.
        if ($parents->isEmpty()) {
            return 0;
        }

        $parentIds = [];
        foreach ($parents as $parent) {
            $parentIds[self::locationKey($parent->district_en, $parent->upazila_en)] = (int) $parent->id;
        }

        $saved = DB::transaction(function () use ($records, $parentIds) {
            $existingByParent = DB::table('unions')
                ->get(['id', 'upazila_id', 'name_bn', 'name_en'])
                ->groupBy('upazila_id');
            $count = 0;
            $now = now();

            foreach ($records as $record) {
                $parentKey = self::locationKey($record['district_en'] ?? '', $record['upazila_en'] ?? '');
                $upazilaId = $parentIds[$parentKey] ?? null;
                if (! $upazilaId) {
                    throw new RuntimeException('Pourashava parent upazila not found: '.($record['name_en'] ?? 'unknown'));
                }

                $nameEnKey = self::nameKey($record['name_en'] ?? '');
                $nameBnKey = self::nameKey($record['name_bn'] ?? '');
                $match = ($existingByParent->get($upazilaId) ?? collect())->first(fn ($row) =>
                    self::nameKey((string) $row->name_en) === $nameEnKey
                    || self::nameKey((string) $row->name_bn) === $nameBnKey
                );

                $values = [
                    'name_bn' => $record['name_bn'],
                    'name_en' => $record['name_en'],
                    'type' => 'pourashava',
                    'lat' => $record['lat'] ?? null,
                    'lng' => $record['lng'] ?? null,
                    'is_active' => true,
                    'updated_at' => $now,
                ];

                if ($match) {
                    // Reuse an existing same-name row so old listings keep their location ID.
                    DB::table('unions')->where('id', $match->id)->update($values);
                    $match->name_bn = $record['name_bn'];
                    $match->name_en = $record['name_en'];
                } else {
                    $id = DB::table('unions')->insertGetId($values + [
                        'upazila_id' => $upazilaId,
                        'created_at' => $now,
                    ]);
                    $existingByParent->put($upazilaId, ($existingByParent->get($upazilaId) ?? collect())->push((object) [
                        'id' => $id,
                        'upazila_id' => $upazilaId,
                        'name_bn' => $record['name_bn'],
                        'name_en' => $record['name_en'],
                    ]));
                }
                $count++;
            }

            return $count;
        });

        GeoData::forget();

        return $saved;
    }

    private static function locationKey(string $district, string $upazila): string
    {
        return self::nameKey($district).'|'.self::nameKey($upazila);
    }

    private static function nameKey(string $value): string
    {
        $value = mb_strtolower(trim($value));
        $value = preg_replace('/\\s+(?:district|upazila|thana|pourashava|paurashava|municipality)$/iu', '', $value);
        $value = preg_replace('/\\s*(?:জেলা|উপজেলা|থানা|পৌরসভা)$/u', '', $value);

        return preg_replace('/[^\\p{L}\\p{N}]+/u', '', $value) ?? '';
    }
}
