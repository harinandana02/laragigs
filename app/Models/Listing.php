<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Listing extends Model
{
    //

    use HasFactory;

    protected $fillable = ['title', 'company','location','website','email', 'description', 'tags', 'logo', 'user_id'];

    public function scopeFilter($query, array $filters)
    {
        // If a tag filter was passed, filter listings by the tag name (partial match)
        if ($filters['tag'] ?? false) {
            $query->where('tags', 'like', '%' . $filters['tag'] . '%');
        }

        // Return the query builder to allow method chaining

         if ($filters['search'] ?? false) {
            $query->where('title', 'like', '%' . $filters['search'] . '%')
            ->orwhere('description', 'like', '%' . request('search') . '%')
            ->orwhere('description', 'like', '%' . request('search') . '%');
        }

        return $query;
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

}
