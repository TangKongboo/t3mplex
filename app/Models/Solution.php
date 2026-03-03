<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Solution extends Model
{
    //
    protected $fillable = [
  'title','slug','excerpt','content','icon','cover_image','is_active',
];
}
