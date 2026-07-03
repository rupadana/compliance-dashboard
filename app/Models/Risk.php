<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Risk extends Model
{
    protected $fillable = ['title', 'severity', 'likelihood', 'impact', 'status', 'owner', 'control_code'];

    public const SEVERITIES = [
        'low' => 'Low',
        'medium' => 'Medium',
        'high' => 'High',
        'critical' => 'Critical',
    ];

    public const STATUSES = [
        'open' => 'Open',
        'mitigating' => 'Mitigating',
        'accepted' => 'Accepted',
        'closed' => 'Closed',
    ];

    public function severityLabel(): string
    {
        return self::SEVERITIES[$this->severity] ?? $this->severity;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function score(): int
    {
        return $this->likelihood * $this->impact;
    }
}
