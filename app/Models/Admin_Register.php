<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;


class Admin_Register extends Authenticatable
{
    protected $table = 'admin_register';

    protected $fillable = [
        'name',
        'email',
        'password',
       ];
    protected $hidden = [
        'password'
    ];
}
