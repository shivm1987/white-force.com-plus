<?php

namespace App\Services\RelatedCandidate;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Indian city / state lookups from the cities and states tables.
 * Location columns hold free text ("Sector 76, Noida - UP") or sometimes a city id ("2232").
 */
class LocationResolver
{
    public const INDIA_COUNTRY_ID = 101;

    private static ?array $cityStates = null;
    private static ?array $states = null;
    private static array $cityNamesById = [];

    /** lower state name => display name */
    public static function states(): array
    {
        if (self::$states === null) {
            self::$states = Cache::remember('rc_india_states_v1', 86400, function () {
                return DB::table('states')->where('country_id', self::INDIA_COUNTRY_ID)
                    ->orderBy('name')->pluck('name', 'id')
                    ->mapWithKeys(fn ($name) => [strtolower(trim($name)) => trim($name)])
                    ->all();
            });
        }

        return self::$states;
    }

    /** Words that are city names somewhere but usually just part of an address */
    private const NOT_A_CITY = ['nagar', 'rani', 'camp', 'colony', 'sector', 'road', 'station', 'market', 'central', 'east', 'west', 'north', 'south', 'new', 'old', 'city', 'main', 'park'];

    /** lower city name => lower state names (a few names exist in several states), for Indian cities */
    public static function cityStates(): array
    {
        if (self::$cityStates === null) {
            self::$cityStates = Cache::remember('rc_india_city_states_v2', 86400, function () {
                $map = [];
                $rows = DB::table('cities')->join('states', 'states.id', '=', 'cities.state_id')
                    ->where('states.country_id', self::INDIA_COUNTRY_ID)
                    ->orderBy('cities.id')
                    ->get(['cities.name as city', 'states.name as state']);
                foreach ($rows as $row) {
                    $city = self::clean($row->city);
                    if (strlen($city) >= 3 && ! in_array($city, self::NOT_A_CITY, true)) {
                        $map[$city][] = self::clean($row->state);
                    }
                }

                return array_map(fn ($states) => array_values(array_unique($states)), $map);
            });
        }

        return self::$cityStates;
    }

    /** Cities of a state (for the filter dropdown) */
    public static function citiesOfState(string $stateName): array
    {
        $state = self::clean($stateName);

        return array_values(array_map('ucwords', array_keys(array_filter(self::cityStates(), fn ($states) => in_array($state, $states, true)))));
    }

    /** "2232" => "jabalpur"; text is returned cleaned */
    public static function resolveIds(?string $value): string
    {
        $parts = [];
        foreach (preg_split('/[,|]/', (string) $value) as $part) {
            $part = trim($part);
            if ($part !== '' && ctype_digit($part)) {
                if (! array_key_exists($part, self::$cityNamesById)) {
                    self::$cityNamesById[$part] = (string) DB::table('cities')->where('id', $part)->value('name');
                }
                $part = self::$cityNamesById[$part];
            }
            if ($part !== '') {
                $parts[] = $part;
            }
        }

        return self::clean(implode(', ', $parts));
    }

    /** Known city / area names found inside free text */
    public static function findCities(string $text): array
    {
        $words = explode(' ', self::clean($text));
        $cities = self::cityStates();
        $areas = self::areaIndex();
        $found = [];
        $count = count($words);
        for ($i = 0; $i < $count; $i++) {
            for ($len = 3; $len >= 1; $len--) {
                if ($i + $len > $count) {
                    continue;
                }
                $gram = implode(' ', array_slice($words, $i, $len));
                if (strlen($gram) >= 3 && (isset($cities[$gram]) || isset($areas[$gram]))) {
                    $found[] = $gram;
                    $i += $len - 1;
                    break;
                }
            }
        }

        return array_values(array_unique($found));
    }

    /** State names found in the text, directly or through the cities in it */
    public static function findStates(string $text): array
    {
        $clean = ' ' . self::clean($text) . ' ';
        $found = [];
        foreach (array_keys(self::states()) as $state) {
            if (str_contains($clean, ' ' . $state . ' ')) {
                $found[] = $state;
            }
        }
        $cityStates = self::cityStates();
        foreach (self::findCities($text) as $city) {
            foreach (self::expandCity($city) as $name) {
                if (isset($cityStates[$name])) {
                    array_push($found, ...$cityStates[$name]);
                    break;
                }
            }
        }

        return array_values(array_unique($found));
    }

    /** A city plus its areas / alternate names */
    public static function expandCity(string $city): array
    {
        $city = self::clean($city);
        foreach (MatchDictionary::CITY_AREAS as $group) {
            if (in_array($city, $group, true)) {
                return $group;
            }
        }

        return [$city];
    }

    public static function isState(string $text): bool
    {
        return isset(self::states()[self::clean($text)]);
    }

    public static function clean(?string $text): string
    {
        $text = strtolower(sanitizeSpecialCharsTitle((string) $text));
        $text = preg_replace('/[^a-z0-9 ]/', ' ', $text);

        return trim(preg_replace('/\s+/', ' ', $text));
    }

    /** area => main city of its group */
    private static function areaIndex(): array
    {
        static $index = null;
        if ($index === null) {
            $index = [];
            foreach (MatchDictionary::CITY_AREAS as $group) {
                foreach ($group as $area) {
                    $index[$area] = $group[0];
                }
            }
        }

        return $index;
    }
}
