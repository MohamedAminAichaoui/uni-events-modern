<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
<<<<<<< HEAD
use Illuminate\Support\Str;
=======
>>>>>>> cd7b006f4296d15abf02673323cd3111028d8ab2

class Registration extends Model
{
    protected $fillable = ['user_id', 'event_id'];

<<<<<<< HEAD
    protected function casts(): array
    {
        return [
            'checked_in_at' => 'datetime',
        ];
    }

=======
>>>>>>> cd7b006f4296d15abf02673323cd3111028d8ab2
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
<<<<<<< HEAD

    /** Gives the registration a ticket code the first time it is needed. */
    public function ensureTicketCode(): string
    {
        if (! $this->ticket_code) {
            $this->ticket_code = Str::upper(Str::random(12));
            $this->save();
        }

        return $this->ticket_code;
    }
=======
>>>>>>> cd7b006f4296d15abf02673323cd3111028d8ab2
}
