<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

/**
 * Date range picked in the admin (today, week, month, year or custom)
 * plus the range right before it, for comparisons.
 */
class Period
{
    public const OPTIONS = ['today' => 'اليوم', 'week' => 'آخر ٧ أيام', 'month' => 'هذا الشهر', 'year' => 'هذه السنة', 'custom' => 'فترة مخصصة'];

    public function __construct(
        public string $key,
        public CarbonImmutable $start,
        public CarbonImmutable $end,
    ) {}

    public static function fromRequest(Request $request, string $default = 'month'): self
    {
        $key = array_key_exists($request->query('period'), self::OPTIONS) ? $request->query('period') : $default;
        $now = CarbonImmutable::now();

        if ($key === 'custom') {
            try {
                $start = CarbonImmutable::parse($request->query('from'))->startOfDay();
                $end = CarbonImmutable::parse($request->query('to'))->endOfDay();
                if ($end->lt($start)) {
                    [$start, $end] = [$end->startOfDay(), $start->endOfDay()];
                }

                return new self('custom', $start, min($end, $now->endOfDay()));
            } catch (\Throwable) {
                $key = $default;
            }
        }

        return match ($key) {
            'today' => new self('today', $now->startOfDay(), $now->endOfDay()),
            'week' => new self('week', $now->subDays(6)->startOfDay(), $now->endOfDay()),
            'year' => new self('year', $now->startOfYear(), $now->endOfDay()),
            default => new self('month', $now->startOfMonth(), $now->endOfDay()),
        };
    }

    public function previous(): self
    {
        $days = $this->start->diffInDays($this->end->startOfDay()) + 1;

        return new self($this->key, $this->start->subDays($days), $this->start->subSecond());
    }

    // hours for one day, months for long ranges, days otherwise
    public function bucket(): string
    {
        $days = $this->start->diffInDays($this->end) + 1;

        return match (true) {
            $days <= 1.01 => 'hour',
            $days > 62 => 'month',
            default => 'day',
        };
    }

    public function label(): string
    {
        return $this->key === 'custom'
            ? $this->start->format('Y/m/d').' – '.$this->end->format('Y/m/d')
            : __(self::OPTIONS[$this->key]);
    }

    public function query(): array
    {
        return $this->key === 'custom'
            ? ['period' => 'custom', 'from' => $this->start->toDateString(), 'to' => $this->end->toDateString()]
            : ['period' => $this->key];
    }
}
