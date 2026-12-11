<?php

namespace App\Models;

use Database\Factories\CompetitionSettingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['fields_count'])]
class CompetitionSetting extends Model
{
    /** @use HasFactory<CompetitionSettingFactory> */
    use HasFactory;

    /**
     * The number of fields when the administrator has not set one.
     */
    public const DEFAULT_FIELDS_COUNT = 30;

    /**
     * The competition_settings table has no timestamp columns.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Get the settings of the competition. The table holds a single row; until the
     * administrator saves the settings, an unsaved row with the defaults is returned.
     */
    public static function current(): self
    {
        return self::query()->first() ?? new self(['fields_count' => self::DEFAULT_FIELDS_COUNT]);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fields_count' => 'integer',
        ];
    }
}
