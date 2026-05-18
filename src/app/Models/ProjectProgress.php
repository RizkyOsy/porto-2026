<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectProgress extends Model
{
    protected $table = 'project_progresses';

    protected $fillable = [
        'title',
        'slug',
        'description',
        'progress',
        'status',
        'icon',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'progress' => 'integer',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}