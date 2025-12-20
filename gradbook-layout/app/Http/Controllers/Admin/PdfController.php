<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\GraduationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PdfController extends Controller
{
    public function __construct(
        protected GraduationService $graduationService
    ) {}

    public function generate(Request $request)
    {
        $graduates = $this->graduationService->getGraduates($request);

        $pdf = Pdf::loadView('admin.pdf.graduation', compact('graduates'))
            ->setPaper('A4', 'portrait');

        return $pdf->download('graduation-book.pdf');
    }
}
