<?php

namespace App\Models;

use App\Models\User;
use App\Models\Ticket;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Post extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * @TODO: Laravel has to let me set the type of this variable.
     */
    protected $fillable = ['content', 'user_id', 'ticket_id',];

    /**
     * Tell Laravel to "touch" the ticket when this post is updated
     * @TODO: Laravel has to let me set the type of this variable.
     */
    protected $touches = ['ticket',];

    /**
     * Get the relative User model.
     */
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    /**
     * Get the relative User model.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
