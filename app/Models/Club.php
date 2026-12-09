<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Club extends Model
{
<<<<<<< HEAD
    protected $fillable = ['name', 'acronym', 'description', 'email', 'logo_path'];

    public function logoUrl(): ?string
    {
        return $this->logo_path ? asset('storage/'.$this->logo_path) : null;
    }
=======
    protected $fillable = ['name', 'acronym', 'description', 'email'];
>>>>>>> cd7b006f4296d15abf02673323cd3111028d8ab2

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function managers(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'club_members')->withTimestamps();
    }
}
