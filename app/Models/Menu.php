<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Support\Facades\DB;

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

    public static function getParentMenu($group_id, $level)
    {
        return Self::where('is_active', true)
                ->where('group_id', $group_id)
                ->where('level', $level - 1)
                ->whereNull('url')->select('id', 'name')->get();
    }

    public static function treeList()
    {
        $Query = "
            WITH RECURSIVE menu_tree AS (
                SELECT 
                    id,
                    name,
                    parent_id,
                    level,
                    url,
                    sort,
                    LPAD(sort::text, 5, '0') AS path,
                    is_active
                FROM menus
                WHERE parent_id IS NULL
                AND is_active = true

                UNION ALL

                SELECT 
                    m.id,
                    m.name,
                    m.parent_id,
                    m.level,
                    m.url,
                    m.sort,
                    mt.path || '.' || LPAD(m.sort::text, 5, '0'),
                    m.is_active
                FROM menus m
                JOIN menu_tree mt ON m.parent_id = mt.id
                WHERE m.is_active = true
            )
            SELECT * FROM menu_tree
            ORDER BY path
        ";
        return Self::hydrate(DB::select($Query));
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