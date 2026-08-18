<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model
{
    use HasFactory;

    protected $table = 'projects';

    protected $fillable = ['name', 'image', 'project_url', 'skill_id', 'user_id'];

    /**
     * Get the skill that owns this project
     */
    public function skill()
    {
        return $this->belongsTo(Skill::class);
    }

    /**
     * Get the user that owns this project
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
