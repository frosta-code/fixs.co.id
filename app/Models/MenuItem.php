<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'parent_id',
        'title',
        'url',
        'order',
        'target',
        'is_active',
    ];

    public function parent()
    {
        return $this->belongsTo(MenuItem::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(MenuItem::class, 'parent_id')->orderBy('order', 'asc');
    }

    public function scopeRoot($query)
    {
        return $query->whereNull('parent_id')->orderBy('order', 'asc');
    }

    public static function getNestedTree()
    {
        return static::whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('order', 'asc')
            ->with(['children' => function($q) {
                $q->where('is_active', true)->orderBy('order', 'asc')->with(['children' => function($q2) {
                    $q2->where('is_active', true)->orderBy('order', 'asc');
                }]);
            }])
            ->get();
    }
}

