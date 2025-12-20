<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\GraduationService;
use Illuminate\Http\Request;

class GraduationController extends Controller
{
    public function __construct(
        protected GraduationService $graduationService
    ) {}

    public function index(Request $request)
    {
        return view('public.graduation.index', [
            'data' => $this->graduationService->getGraduates($request)
        ]);
    }
}
