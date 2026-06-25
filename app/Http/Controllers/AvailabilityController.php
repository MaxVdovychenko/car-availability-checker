<?php

namespace App\Http\Controllers;

use App\Services\AvailabilityCalculator;
use Illuminate\Http\Request;

class AvailabilityController extends Controller
{
    public function __construct(
        private AvailabilityCalculator $calculator
    ) {
    }

    public function index(Request $request)
    {
        $year = (int)$request->get('year', 2023);
        $month = (int)$request->get('month', 1);

        return response()->json(
            $this->calculator->calculate($year, $month)
        );
    }
}
