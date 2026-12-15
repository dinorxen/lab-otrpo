<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['user_id', 'action', 'country_id', 'fact_id', 'friend_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function friend()
    {
        return $this->belongsTo(User::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function fact()
    {
        return $this->belongsTo(HistoricalFact::class);
    }
}
