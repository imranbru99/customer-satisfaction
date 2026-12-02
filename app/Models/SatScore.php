<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SatScore extends Model
{
    protected $table = 'sat_scores';

    protected $fillable = ['customer', 'score', 'words', 'on_date'];

    protected $casts = ['on_date' => 'date'];
}
