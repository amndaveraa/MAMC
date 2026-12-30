<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ApplicationPdfController extends Controller
{
    public function download(Request $request, Application $application): Response
    {
        $user = $request->user();

        abort_unless(
            $user && (($user->isCodlAdmin() && $application->status !== 'draft') || $application->user_id === $user->id),
            403,
            'You are not authorized to download this document.'
        );

        $application->load([
            'user',
            'microCredentialType',
            'versions' => fn ($query) => $query->latest('id')->with(['credentialDetails', 'umcModuleDetail']),
            'academicReviews.reviewer',
        ]);

        $version = $application->versions->first();

        $pdf = Pdf::loadView('pdf.mc-development-template', [
    'application' => $application,
    'version' => $version,
    'isUmc' => $application->microCredentialType?->code === 'UMC',
])->setPaper('a4', 'portrait');

        $filename = sprintf(
            '%s-%s.pdf',
            $application->application_number,
            str_replace([' ', '/'], '-', $version?->version_number ?? 'V1')
        );

        return $pdf->download($filename);
    }
}