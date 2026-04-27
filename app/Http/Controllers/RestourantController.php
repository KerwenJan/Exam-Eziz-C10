<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RestourantController extends Controller
{
    public function restourantIndex()
    {
        $restorants = \App\Models\Restourant::get();

        return view(
            'retourants.index',
            compact([
                'restorants'
            ])
        );

    }
}
