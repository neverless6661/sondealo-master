<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $table = "planes";
    protected $fillable = ['id_plan', 'name', 'amount', 'currency', 'interval', 'frequency', 'trial_period_days', 'status', 'expiry_count', 'limit'];
}
