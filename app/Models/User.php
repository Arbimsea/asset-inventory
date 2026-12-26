<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    public $timestamps = false;
    protected $authPasswordName = 'password_hash';
    protected $rememberTokenName = '';
    protected $hidden = ['password_hash'];
}
