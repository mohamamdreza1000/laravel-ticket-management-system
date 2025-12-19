<?php

namespace App\Models;

use App\Models\Ticket;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    /**
     * Disable timestamps for this model.
     * @TODO: Laravel has to let me set the type to bool.
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     * @TODO: Laravel has to let me set the type of this variable.
     */
    protected $fillable = ['title',];

    /**
     * Get the relative Ticket models.
     */
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }
}
