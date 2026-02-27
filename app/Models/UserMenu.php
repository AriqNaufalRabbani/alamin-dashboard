<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserMenu extends Model
{
    use SoftDeletes;

    protected $table = 'user_menu';

    protected $fillable = [
        'user_id',
        'menu_id',
        'can_view',
        'can_create',
        'can_edit',
        'can_delete'
    ];

    protected $casts = [
        'can_view' => 'boolean',
        'can_create' => 'boolean',
        'can_edit' => 'boolean',
        'can_delete' => 'boolean',
        'deleted_at' => 'datetime'
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
  
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}