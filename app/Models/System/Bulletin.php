<?php

namespace App\Models\System;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Bulletin extends Model
{
    use HasFactory, LogsActivity;

    public $timestamps = true;

    public $table = 'bulletins';

    public $casts = [

        'title' => 'json',

    ];

    // public $guarded = ['id'];

    protected $fillable = [
        'title',
        'rank',
        'document_type_id',
        'description',
        'status',
        'published_date',
        'created_by',
        'updated_by',
        'is_special'
    ];

    protected static $logName = 'bulletin';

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


    public function documentType()
    {
        return $this->belongsTo(DocumentType::class, 'document_type_id');
    }

    public function subDocumentType()
    {
        return $this->belongsTo(DocumentType::class, 'sub_document_type_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
