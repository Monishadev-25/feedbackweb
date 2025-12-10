<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeedbackNew extends Model
{
    protected $fillable = ['comment', 'rating', 'form_id'];
}
