<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model
{
    use HasFactory;

    protected $table = 'projects';

    protected $fillable = [
        'user_id',
        'project_title',
        'project_name',
        'client_name',
        'role',
        'start_date',
        'is_ongoing',
        'description',
        'end_date',
        'techologies',
        'github_url',
        'project_url',
        'thumbnail'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}