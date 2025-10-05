<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Country extends Model
{
    use HasFactory, SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $fillable = ['code', 'name'];

    public function priceLists()
    {
        return $this->hasMany(PriceList::class, 'country_code', 'code');
    }

    public static function findByCode($code)
    {
        return self::where('code', $code)->first();
    }
}
