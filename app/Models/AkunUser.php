<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AkunUser extends Model
{
    use SoftDeletes;

    protected $table = 'akun_user';
    protected $primaryKey = 'id_user';
}