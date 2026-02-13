<?php
namespace App\Models;

use App\Enums\ContentTypeEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Content extends Model
{
use HasFactory, LogsActivity;

protected $fillable = [
'group_id',
'type',
'title',
'file_path',
'uploaded_by',
'deadline', // لازم تضيف الحقل هنا
];

protected $casts = [
'type' => ContentTypeEnum::class,
'deadline' => 'datetime', // مهم عشان نقدر نستخدم format() و مقارنة الوقت
];

// ==== Helpers للديدلاين ====
public function hasDeadline(): bool
{
return !is_null($this->deadline);
}

public function isExpired(): bool
{
return $this->hasDeadline() && $this->deadline->isPast();
}

// ==== Relations ====
public function group()
{
return $this->belongsTo(Group::class);
}

public function submissions()
{
return $this->hasMany(AssignmentSubmission::class);
}

public function uploadedBy()
{
return $this->belongsTo(Assistant::class, 'uploaded_by');
}

public function grades()
{
return $this->hasMany(Grade::class);
}

public function assignmentSubmissions()
{
return $this->hasMany(AssignmentSubmission::class);
}

// ==== Activity log ====
public function getActivitylogOptions(): LogOptions
{
return LogOptions::defaults()
->logOnly([
'group_id',
'type',
'title',
'file_path',
'uploaded_by',
'deadline', 
])
->logOnlyDirty()
->dontSubmitEmptyLogs()
->useLogName('content')
->setDescriptionForEvent(
fn(string $eventName) => "Content was {$eventName}"
);
}
}
