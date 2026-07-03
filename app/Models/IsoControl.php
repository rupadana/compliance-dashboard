<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IsoControl extends Model
{
    protected $fillable = ['code', 'name', 'theme', 'status', 'owner', 'notes'];

    public const THEMES = [
        'organizational' => 'Organizational',
        'people' => 'People',
        'physical' => 'Physical',
        'technological' => 'Technological',
    ];

    public const STATUSES = [
        'implemented' => 'Implemented',
        'in_progress' => 'In Progress',
        'not_started' => 'Not Started',
        'not_applicable' => 'Not Applicable',
    ];

    public function themeLabel(): string
    {
        return self::THEMES[$this->theme] ?? $this->theme;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
