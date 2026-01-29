<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class menu_mgt extends Model
{
    use HasFactory;

    protected $table = 'menu_mgts';

    protected $fillable = [
        'menu_name',
        'module_id',
        'content_id',
        'display_order',
        'menu_level',
        'is_active',
    ];

    public function modul_mgt()
    {
        return $this->belongsTo(modul_mgt::class, 'module_id');
    }

    public function content()
    {
        return $this->belongsTo(content_mgt::class, 'content_id');
    }
}
