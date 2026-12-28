<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Model;

class Extra extends Model
{
    use HasLocalizedFields;

    protected $fillable = ['name_ar', 'name_en', 'price', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function toMenuItem(): array
    {
        return ['id' => 'x'.$this->id, 'n' => $this->t('name'), 'p' => $this->price];
    }
}
