<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class member2 extends Model
{
    protected $table = "members2";
    protected $primaryKey = "member_id";
    public $incrementing = false;
    protected $keyType = "string";

}

