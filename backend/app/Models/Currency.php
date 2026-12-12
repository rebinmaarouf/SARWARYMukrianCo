<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasAudit;

class Currency extends Model
{
    use HasAudit;
    protected $fillable = [
        'name',
        'code',
        'symbol',
        'is_base',
    ];

    protected $casts = [
        'is_base' => 'boolean',
    ];

    protected $appends = ['current_rate'];

    public function exchangeRates()
    {
        return $this->hasMany(ExchangeRate::class);
    }

    public function getCurrentRateAttribute()
    {
        return \App\Services\ExchangeRateService::getRateForCurrency($this);
    }
}
