<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = [
        'title',
        'description',
        'category',
        'is_active',
        'assigned_to',
        'due_date',
    ];

    public function logs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}