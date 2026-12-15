<?php

namespace App\Http\Controllers\Admin\Tour;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class EditAssetController extends Controller
{
    public function index()
    {
        return Inertia::render('admin/tour/EditAsset');
    }
}
