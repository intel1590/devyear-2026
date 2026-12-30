<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LearningRecord extends Model
{
    protected $fillable = ['title', 'description', 'technology', 'learned_on', 'resource_url'];
    protected function casts(): array { return ['learned_on' => 'date']; }
}
