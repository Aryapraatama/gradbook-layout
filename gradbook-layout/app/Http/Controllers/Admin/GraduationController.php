<?php

namespace App\Http\Controllers\Admin;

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
        return view('admin.graduation.index', [
            'data' => $this->graduationService->getGraduates($request)
        ]);
    }
}
