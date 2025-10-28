<?php

namespace App\Models\System;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Team extends Model
{
    use HasFactory, LogsActivity;

    public $timestamps = true;

    public $table = 'teams';

    public $casts = [
        'name' => 'json',
        'interest' => 'json',
    ];

    public $guarded = ['id'];

    protected static $logName = 'Team';

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName(self::$logName)
            ->setDescriptionForEvent(fn(string $eventName) => "This model has been {$eventName}");
    }


    public function files()
    {
        return $this->morphMany(File::class, 'fileable');
    }
}
