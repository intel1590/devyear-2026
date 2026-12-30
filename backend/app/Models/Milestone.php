<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Milestone extends Model
{
    protected $fillable = ['title', 'description', 'category', 'occurred_on', 'url'];
    protected function casts(): array { return ['occurred_on' => 'date']; }
}
