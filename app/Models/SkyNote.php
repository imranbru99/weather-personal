<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SkyNote extends Model
{
    protected $table = 'sky_notes';

    protected $fillable = ['place', 'condition', 'for_date', 'changed_plan'];

    protected $casts = ['for_date' => 'date', 'changed_plan' => 'boolean'];
}
