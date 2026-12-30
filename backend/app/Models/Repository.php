<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Repository extends Model
{
    protected $fillable = ['github_id', 'name', 'full_name', 'description', 'html_url', 'language', 'stars', 'forks', 'is_fork', 'is_private', 'created_at_github', 'pushed_at_github'];
    protected function casts(): array { return ['is_fork' => 'boolean', 'is_private' => 'boolean', 'created_at_github' => 'datetime', 'pushed_at_github' => 'datetime']; }
    public function commits(): HasMany { return $this->hasMany(Commit::class); }
}
