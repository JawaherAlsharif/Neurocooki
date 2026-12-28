<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Model;

class Term extends Model
{
    use HasLocalizedFields;

    protected $guarded = ['id'];
}
