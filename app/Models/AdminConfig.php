<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminConfig extends Model
{
    use HasFactory;

    protected $table = 'admin_config';
<<<<<<< HEAD
    
    protected $fillable = ['password, edit_password'];
    
    protected $hidden = ['password, edit_password'];

   
}
=======

    protected $fillable = ['password','type'];

    protected $hidden = ['password'];
}
>>>>>>> 8c467f84cf4b3b8dd11b43aaa892eb0e5427eedf
