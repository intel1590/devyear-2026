<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Commit extends Model
{
    protected $fillable = ['repository_id', 'sha', 'message', 'author_login', 'author_name', 'committed_at', 'html_url'];
    protected function casts(): array { return ['committed_at' => 'datetime']; }
    public function repository(): BelongsTo { return $this->belongsTo(Repository::class); }
}
