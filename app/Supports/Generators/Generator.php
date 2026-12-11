<?php

use Illuminate\Support\Str;
use App\Enums\Generators\CodePrefix;
use Illuminate\Database\Eloquent\SoftDeletes;


if (!function_exists('generateCode')) {
    function generateCode(CodePrefix $prefix, string $model): string
    {
        do {
            $code = sprintf(
                '%s-%s-%s',
                strtoupper($prefix->value),
                now()->format('Ymd'),
                strtoupper(Str::random(4))
            );

            $exists = $model::query()
                ->where('code', $code)
                ->exists();
        } while ($exists);

        return $code;
    }
}




if (!function_exists('generateSlug')) {
    function generateSlug(string $name, string $model): string
    {
        $original = Str::slug($name);
        $slug = $original;
        $counter = 1;

        $usesSoftDeletes = in_array(
            SoftDeletes::class,
            class_uses_recursive($model)
        );

        do {
            $query = $model::query();

            if ($usesSoftDeletes) {
                $query->withTrashed();
            }

            $exists = $query->where('slug', $slug)->exists();

            if ($exists) {
                $slug = $original . '-' . $counter++;
            }
        } while ($exists);

        return $slug;
    }
}
