<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'parent_id',
        'depth',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(__CLASS__, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(__CLASS__, 'parent_id');
    }

    public function organizations(): BelongsToMany
    {
        return $this->belongsToMany(Organization::class)->withTimestamps();
    }

    public function scopeLimitDepth($query, int $maxDepth = 3)
    {
        return $query->where('depth', '<=', $maxDepth);
    }

    public function collectDescendantIds(array &$collectedIds = [], int $maxDepth = 3): array
    {
        if ($this->depth > $maxDepth) {
            return $collectedIds;
        }
        $collectedIds[] = $this->id;
        foreach ($this->children as $child) {
            $child->collectDescendantIds($collectedIds, $maxDepth);
        }
        return $collectedIds;
    }
}


