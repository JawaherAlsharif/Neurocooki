<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasLocalizedFields;

    public const SLUGS = ['delivery', 'ordering', 'allergens'];

    protected $guarded = ['id'];

    // "title | details" lines
    public function items(): array
    {
        return collect(lines($this->t('items')))
            ->map(fn ($line) => array_map('trim', explode('|', $line, 2)) + [1 => null])
            ->values()->all();
    }

    public function notes(): array
    {
        return lines($this->t('notes'));
    }
}
