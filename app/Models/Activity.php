<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = ['event', 'subject', 'status', 'actor'];

    public static function log(string $event, string $subject, string $status = 'completed', ?string $actor = null): self
    {
        return self::create([
            'event' => $event,
            'subject' => $subject,
            'status' => $status,
            'actor' => $actor ?? auth()->user()?->name,
        ]);
    }
}
