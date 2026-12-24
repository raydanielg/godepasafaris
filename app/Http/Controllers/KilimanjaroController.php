<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\KilimanjaroPackage;
use App\Http\Controllers\Concerns\PreventsSpam;

class KilimanjaroController extends Controller
{
    use PreventsSpam;

    public function index(Request $request)
    {
        $query = KilimanjaroPackage::latest();
        
        if ($request->has('all')) {
            $packages = $query->get();
        } else {
            $packages = $query->take(4)->get();
        }
        
        return view('kilimanjaro.index', compact('packages'));
    }

    public function show($slug)
    {
        $package = KilimanjaroPackage::where('slug', $slug)->firstOrFail();
        $relatedPackages = KilimanjaroPackage::where('id', '!=', $package->id)->limit(3)->get();
        return view('kilimanjaro.show', compact('package', 'relatedPackages'));
    }

    public function routeShow($slug)
    {
        $routeInfo = config('kilimanjaro')[$slug] ?? null;
        abort_if($routeInfo === null, 404);

        return view('kilimanjaro.route', compact('slug', 'routeInfo'));
    }

    public function enquire(Request $request, $id)
    {
        if ($this->isSpamSubmission($request)) {
            $this->logSpamAttempt($request, 'honeypot');

            return $this->bookingReceived($request, 'Thank you! Your inquiry has been received.');
        }

        if ($failure = $this->bookingTimingFailure($request)) {
            return $failure;
        }

        $package = KilimanjaroPackage::findOrFail($id);

        return $this->packageInquiry($request, $package, false);
    }
}
