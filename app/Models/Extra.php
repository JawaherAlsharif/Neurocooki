<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Model;

class Extra extends Model
{
    use HasLocalizedFields;

    protected $fillable = ['name_ar', 'name_en', 'price', 'asks_text', 'is_active'];

    // the longest text we can write on a cake
    public const TEXT_MAX = 25;

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'asks_text' => 'boolean'];
    }

    public function toMenuItem(): array
    {
        return ['id' => 'x'.$this->id, 'n' => $this->t('name'), 'p' => $this->price, 'txt' => (bool) $this->asks_text];
    }
}
