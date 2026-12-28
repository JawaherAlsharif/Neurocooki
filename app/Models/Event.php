<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasLocalizedFields;

    public const GROUPS = ['uni', 'fair', 'team'];

    protected $fillable = [
        'number', 'symbol', 'name_ar', 'name_en', 'group', 'color', 'col', 'row',
        'host_ar', 'host_en', 'place_ar', 'place_en', 'served_ar', 'served_en',
        'note_ar', 'note_en', 'held_on', 'image',
    ];

    protected function casts(): array
    {
        return ['held_on' => 'date'];
    }

    // shape used by the periodic table script
    public function toTableCell(): array
    {
        return [
            'z' => $this->number,
            's' => $this->symbol,
            'n' => $this->t('name'),
            'g' => $this->group,
            'c' => $this->color,
            'pos' => [$this->col, $this->row],
            'img' => $this->image ? asset($this->image) : null,
            'host' => $this->t('host'),
            'place' => $this->t('place'),
            'served' => $this->t('served'),
            'day' => $this->t('note'),
        ];
    }
}
