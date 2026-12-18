<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Report extends Model
{
    protected $fillable = [
        'protocol', 'category', 'content',
        'city', 'neighborhood', 'status',
    ];

    protected $attributes = [
        'status' => 'recebido',
    ];

    protected static function booted(): void
    {
        static::creating(function (Report $report) {
            if (empty($report->protocol)) {
                $report->protocol = strtoupper(Str::random(8));
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'protocol';
    }
}