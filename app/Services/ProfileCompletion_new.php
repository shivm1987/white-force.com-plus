<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ProfileCompletion
{
    /** Ye columns % me count nahi honge. Aur bhi system columns hatane hon to yahan jodo. */
    public const EXCLUDE = [
        'id',
        'created_at',
        'updated_at',
        'deleted_at',
        'parser_data_percentage',
        'edited_data_percentage',
    ];

    private static ?array $fields = null;

    /** candidates table ke saare columns (EXCLUDE ke alawa), ek request/worker me ek baar hi DB se aate hain */
    public static function fields(): array
    {
        if (self::$fields === null) {
            self::$fields = array_values(array_diff(Schema::getColumnListing('candidates'), self::EXCLUDE));
        }
        return self::$fields;
    }

    public static function isFilled($v): bool
    {
        if (is_null($v)) {
            return false;
        }
        if (is_array($v)) {
            return count(array_filter($v, fn ($x) => $x !== null && $x !== '')) > 0;
        }
        $s = strtolower(trim((string) $v));
        return $s !== '' && !in_array($s, ['[]', '{}', 'null', '0000-00-00', '0000-00-00 00:00:00'], true);
    }

    /** Model, stdClass (DB::table row) ya array, teeno chalenge */
    public static function calculate($candidate): float
    {
        $row = $candidate instanceof Model ? $candidate->getAttributes() : (array) $candidate;

        $fields = self::fields();
        if (!$fields) {
            return 0;
        }

        $filled = 0;
        foreach ($fields as $f) {
            if (self::isFilled($row[$f] ?? null)) {
                $filled++;
            }
        }

        return round(($filled / count($fields)) * 100, 2);
    }

    /** Create ke baad: DB ki asli row (defaults ke saath) se parser + edited dono set */
    public static function syncCreated($candidateId): void
    {
        $row = DB::table('candidates')->where('id', $candidateId)->first();
        if (!$row) {
            return;
        }
        $pct = self::calculate($row);

        DB::table('candidates')->where('id', $candidateId)->update([
            'parser_data_percentage' => $pct,
            'edited_data_percentage' => $pct,
        ]);
    }

    /** DB::table()->update() ke baad call karo, ye sirf edited % update karta hai */
    public static function syncEdited($candidateId): void
    {
        $row = DB::table('candidates')->where('id', $candidateId)->first();
        if (!$row) {
            return;
        }

        DB::table('candidates')->where('id', $candidateId)->update([
            'edited_data_percentage' => self::calculate($row),
        ]);
    }
}