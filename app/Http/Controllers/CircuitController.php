<?php

namespace App\Http\Controllers;

use App\Support\SafariCircuits;

class CircuitController extends Controller
{
    /** Landing page listing all four safari circuits. */
    public function index()
    {
        $circuits = SafariCircuits::withDestinationImages(config('circuits', []));

        return view('circuits.index', compact('circuits'));
    }

    /** Detailed page for a single circuit, with map and related destinations. */
    public function show(string $slug)
    {
        $configured = config("circuits.$slug");
        abort_if(! $configured, 404);

        $circuit = SafariCircuits::withDestinationImages([$slug => $configured])[$slug];

        return view('circuits.show', compact('circuit'));
    }
}
