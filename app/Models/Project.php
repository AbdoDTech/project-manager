<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'desc', 'pages',
    ];

    protected function user(){
        return $this->belongsTo('App\Models\User');
    }
}
