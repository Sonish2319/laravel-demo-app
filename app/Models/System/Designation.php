<?php

namespace App\Models\System;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Designation extends Model
{
    use HasFactory, LogsActivity;

    public $timestamps = true;


    public $casts = [

        'title' => 'json'
    ];

    public $guarded = ['id'];

    protected static $logName = 'Designation';

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName(self::$logName)
            ->setDescriptionForEvent(fn(string $eventName) => "This model has been {$eventName}");
    }
    public function staffs()
    {
        return $this->hasMany(Staff::class);
    }
}
