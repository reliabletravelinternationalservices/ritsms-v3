<?php

use Illuminate\Support\Str;
use App\Enums\Generators\CodePrefix;
use Illuminate\Database\Eloquent\SoftDeletes;

if (!function_exists('generateCode')) {
    function generateCode(CodePrefix $prefix, string $model): string
    {
        do {
            $code = strtoupper($prefix->value)
                . '-' . now()->format('Ymd')
                . '-' . strtoupper(Str::random(4));
        } while ($model::where('code', $code)->exists());

        return $code;
    }
}


if (!function_exists('generateSlug')) {
    function generateSlug(string $name, string $model): string
    {
        $slug = Str::slug($name);

        $original = $slug;
        $counter = 1;

        $query = $model::query();

        if (in_array(
            SoftDeletes::class,
            class_uses_recursive($model)
        )) {
            $query->withTrashed();
        }

        while ($query->where('slug', $slug)->exists()) {
            $slug = $original . '-' . $counter++;
        }

        return $slug;
    }
}
