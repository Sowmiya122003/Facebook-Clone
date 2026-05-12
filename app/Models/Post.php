<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;

#[Fillable(['description', 'user_id', 'attachment','visibility'])]
#[Hidden(['remember_token'])]
class Post extends Model
{
    public $table="post";


    public function user(){
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
