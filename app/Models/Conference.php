<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * 
 * @mixin Builder
 */
class Conference extends Model
{
    protected $fillable = ['title', 'date', 'location', 'content'];
}
