<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Models\MicroCredentialType;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function selectCategory(): View
    {
        $categories = MicroCredentialType::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        return view(
            'developer.applications.select-category',
            compact('categories')
        );
    }

    public function create(string $category): View
    {
        $microCredentialType = MicroCredentialType::query()
            ->where('code', strtoupper($category))
            ->where('is_active', true)
            ->firstOrFail();

        return view(
            'developer.applications.create',
            compact('microCredentialType')
        );
    }
}
