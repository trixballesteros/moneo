<?php

namespace App\Http\Controllers;

use App\Actions\Finance\SeedDefaultCategories;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AddController extends Controller
{
    public function __invoke(Request $request, SeedDefaultCategories $seedDefaultCategories): Response
    {
        $user = $request->user();

        if ($user !== null) {
            $seedDefaultCategories->handle($user);
        }

        return Inertia::render('Add');
    }
}
