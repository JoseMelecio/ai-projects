<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TextAnalysis extends Model
{
    protected $fillable = ['action', 'original_text', 'result'];

}
