<?php

namespace App\Models\System;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Link extends Model
{
    use HasFactory, LogsActivity;

    public $timestamps = true;

    public $table = 'links';

    public $casts = [
        'title' => 'json'
    ];

    public $guarded = ['id'];

    protected static $logName = 'Link';

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName(self::$logName)
            ->setDescriptionForEvent(fn(string $eventName) => "This model has been {$eventName}");
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}
