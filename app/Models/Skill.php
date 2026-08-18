<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Skill extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'image', 'user_id'];

    /**
     * Get all projects for this skill
     */
    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    /**
     * Get the user that owns this skill
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
