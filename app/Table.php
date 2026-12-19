<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Table extends Model
{
    protected $guarded = ['id'];

    public function tamu()
    {
        return $this->hasMany(Guest::class,'table_id');
    }

    public function scopeSearch($query, $term)
    {
        $term = "%$term%";
        $query->where(function ($query) use ($term) {
                $query->where('nama','like',$term)
                        ->orWhereHas('tamu', function($query) use ($term) {
                            $query->where('nama','like',$term);
                        });
        });
    }

    public static function boot() {
        parent::boot();

        static::deleting(function($delete) {
            $delete->tamu()->delete();
        });
    }
}
