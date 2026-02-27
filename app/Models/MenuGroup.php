<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class MenuGroup extends Model
{
    use SoftDeletes, HasUuids;

    protected $table = 'menu_groups';

    protected $fillable = [
        'name',
        'sort',
    ];

    protected $casts = [
        'sort' => 'integer',
    ];

    /**
     * Relasi ke menus
     */
    public function menus()
    {
        return $this->hasMany(Menu::class, 'group_id');
    }
}