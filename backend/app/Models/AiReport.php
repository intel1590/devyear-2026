<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiReport extends Model
{
    protected $fillable = ['year', 'content', 'model'];
    protected function casts(): array { return ['content' => 'array']; }
}
