<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //
    protected $table = 'products';
    protected $fillable = ['InvId', 'PartName', 'PartNo', 'TypeName', 'Status', 'Level']; 
}
