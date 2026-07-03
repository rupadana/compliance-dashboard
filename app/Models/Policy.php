<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Policy extends Model
{
    protected $fillable = ['code', 'name', 'status', 'owner', 'review_due_at'];

    protected function casts(): array
    {
        return ['review_due_at' => 'date'];
    }

    public const STATUSES = [
        'active' => 'Active',
        'draft' => 'Draft',
        'under_review' => 'Under Review',
    ];

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
