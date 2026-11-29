<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class PackageGroupItem extends Pivot
{
    protected $table = 'package_groups_items';

    public $incrementing = true;

    protected $fillable = [
        'package_group_id',
        'package_id',
        'order_number',
    ];
}
