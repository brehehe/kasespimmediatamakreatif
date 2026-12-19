<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    protected $guarded = ['id'];

    public function table()
    {
        return $this->belongsTo('App\Table');
    }

    public function scopeSearch($query, $term)
    {
        $term = "%$term%";
        $query->where(function ($query) use ($term) {
                $query->where('nama','like',$term)
                        ->orWhereHas('table', function($query) use ($term) {
                            $query->where('nama','like',$term);
                        });
        });
    }
}
