<?php

namespace App\Models;

use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ticket extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * @TODO: Laravel has to let me set the type of this variable.
     */
    protected $fillable = ['title', 'status', 'user_id', 'category_id',];

    /**
     * Get the relative Category model.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the relative User model.
     */
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    /**
     * Get the relative User model.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
