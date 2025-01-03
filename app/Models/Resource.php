<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Resource extends Model
{
    use SoftDeletes;

    protected $fillable = [
        "name",
        "code",
        "resource_category_id",
        "duration"
    ];

    /**
     * Categoría del recurso
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function category()
    {
        return $this->belongsTo(ResourceCategory::class);
    }

    /**
     * Undocumented function
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param mixed $category
     * @return void|this
     */
    public function scopeCategoryFilter($query, $category)
    {
        if ($category) {
            return $query->where("resource_category_id", $category);
        }
    }
}
