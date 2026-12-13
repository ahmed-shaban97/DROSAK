<?php

namespace App\Support;

use App\Models\Content;
use App\Models\Group;
use App\Models\ParentModel;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Spatie\Activitylog\Models\Activity;

class ActivityChanges
{
    private const MONEY_FIELDS = ['amount', 'price'];

    private array $names = [];

    private array $castsCache = [];

    public function __construct(array $activities)
    {
        $lookups = $this->lookups();
        $ids = [];

        foreach ($activities as $activity) {
            foreach (['attributes', 'old'] as $bag) {
                foreach ((array) $activity->properties->get($bag, []) as $field => $value) {
                    if (is_scalar($value) && isset($lookups[$field])) {
                        $ids[$field][] = $value;
                    }
                }
            }
        }

        foreach ($ids as $field => $list) {
            $this->names[$field] = $lookups[$field](array_values(array_unique($list)))->all();
        }
    }

    public function rows(Activity $activity): array
    {
        $new = (array) $activity->properties->get('attributes', []);
        $old = (array) $activity->properties->get('old', []);
        $casts = $this->castsFor($activity->subject_type);
        $rows = [];

        foreach (array_unique([...array_keys($new), ...array_keys($old)]) as $field) {
            $before = $old[$field] ?? null;
            $after = $new[$field] ?? null;

            if ($activity->event === 'updated' && $this->same($before, $after)) {
                continue;
            }

            $rows[] = [
                'field' => Str::headline(Str::replaceLast('_id', '', $field)),
                'old'   => $this->format($field, $before, $casts),
                'new'   => $this->format($field, $after, $casts),
            ];
        }

        return $rows;
    }

    private function format(string $field, mixed $value, array $casts): string
    {
        if ($value === null || $value === '') {
            return '—';
        }

        if (is_bool($value)) {
            return $value ? 'Yes' : 'No';
        }

        if (is_array($value)) {
            return json_encode($value, JSON_UNESCAPED_UNICODE);
        }

        $cast = $casts[$field] ?? null;

        if (is_string($cast) && enum_exists($cast)) {
            $case = $cast::tryFrom($value);

            if ($case) {
                return ucfirst(method_exists($case, 'label') ? $case->label() : $case->name);
            }
        }

        if (isset($this->names[$field][$value])) {
            return $this->names[$field][$value] . ' (#' . $value . ')';
        }

        if (in_array($field, self::MONEY_FIELDS, true) && is_numeric($value)) {
            return number_format((float) $value, 2);
        }

        if (is_string($cast) && str_starts_with($cast, 'date') && is_string($value)) {
            try {
                $date = Carbon::parse($value)->timezone(config('app.timezone'));

                return $date->format(match (true) {
                    $cast === 'date'         => 'd M Y',
                    str_contains($cast, ':') => Str::after($cast, ':'),
                    default                  => 'd M Y H:i',
                });
            } catch (\Throwable) {
                return (string) $value;
            }
        }

        if (str_ends_with($field, '_id') || str_ends_with($field, '_by')) {
            return '#' . $value;
        }

        return (string) $value;
    }

    private function same(mixed $a, mixed $b): bool
    {
        if ((is_scalar($a) || $a === null) && (is_scalar($b) || $b === null)) {
            return (string) $a === (string) $b;
        }

        return json_encode($a) === json_encode($b);
    }

    private function castsFor(?string $class): array
    {
        if (! $class || ! class_exists($class)) {
            return [];
        }

        return $this->castsCache[$class] ??= (new $class)->getCasts();
    }

    private function lookups(): array
    {
        $userNames = fn (array $ids) => User::withTrashed()->whereIn('id', $ids)->pluck('name', 'id');

        $viaUser = fn (string $model, bool $trashed = false) => function (array $ids) use ($model, $trashed) {
            $query = $trashed ? $model::withTrashed() : $model::query();

            return $query->with(['user' => fn ($q) => $q->withTrashed()])
                ->whereIn('id', $ids)
                ->get()
                ->mapWithKeys(fn ($m) => [$m->id => $m->user?->name]);
        };

        return [
            'user_id'     => $userNames,
            'uploaded_by' => $userNames,
            'group_id'    => fn (array $ids) => Group::whereIn('id', $ids)->pluck('name', 'id'),
            'content_id'  => fn (array $ids) => Content::whereIn('id', $ids)->pluck('title', 'id'),
            'student_id'  => $viaUser(Student::class, true),
            'teacher_id'  => $viaUser(Teacher::class),
            'parent_id'   => $viaUser(ParentModel::class),
            'recorded_by' => $userNames,
        ];
    }
}
