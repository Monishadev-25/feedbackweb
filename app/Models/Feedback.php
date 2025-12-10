<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Feedback extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = ['user_id','customer_detail', 'rating', 'comment'];
    protected $dates = ['deleted_at'];

    public function agent(){
        return $this->belongsTo(User::class,'user_id');
    }
}
