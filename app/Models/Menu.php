<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Menu extends Model
{
    use SoftDeletes, HasUuids;

    protected $fillable = [
        'name',
        'group_id',
        'url',
        'parent_id',
        'level',
        'sort',
        'icon',
        'is_active'
    ];

    protected $casts = [
        'id' => 'string',
        'parent_id' => 'string',
        'is_active' => 'boolean',
        'deleted_at' => 'datetime'
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function parent()
    {
        return $this->belongsTo(Menu::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Menu::class, 'parent_id');
    }

    public function descendants()
    {
        return $this->children()->with('descendants');
    }

    public function group()
    {
        return $this->belongsTo(MenuGroup::class, 'group_id');
    }
}