<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class EvidenceController extends Controller
{
    public function index(Request $request, Application $application)
    {
        $this->authorizeView($request, $application);
        $files = DB::table('evidence_files')->where('application_id', $application->id)->latest('id')->get();
        $canEdit = $this->canEdit($request, $application);

        return view('pages.evidence', compact('application', 'files', 'canEdit'));
    }

    public function store(Request $request, Application $application)
    {
        abort_unless($this->canEdit($request, $application), 403);
        $request->validate(['file' => ['required', 'file', 'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png', 'max:5120']]);
        $file = $request->file('file');

        DB::table('evidence_files')->insert([
            'application_id' => $application->id,
            'original_name' => $file->getClientOriginalName(),
            'path' => $file->store("evidence/{$application->id}", 'local'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'File uploaded.');
    }

    public function download(Request $request, Application $application, int $file)
    {
        $this->authorizeView($request, $application);
        $record = $this->find($application, $file);

        return Storage::disk('local')->download($record->path, $record->original_name);
    }

    public function destroy(Request $request, Application $application, int $file)
    {
        abort_unless($this->canEdit($request, $application), 403);
        $record = $this->find($application, $file);
        Storage::disk('local')->delete($record->path);
        DB::table('evidence_files')->where('id', $record->id)->delete();

        return back()->with('success', 'File removed.');
    }

    private function find(Application $application, int $file): object
    {
        return DB::table('evidence_files')->where('application_id', $application->id)->where('id', $file)->first() ?? abort(404);
    }

    private function authorizeView(Request $request, Application $application): void
    {
        abort_unless(($request->user()->isCodlAdmin() && $application->status !== 'draft') || $application->user_id === $request->user()->id, 403);
    }

    private function canEdit(Request $request, Application $application): bool
    {
        return $application->user_id === $request->user()->id && $application->status === 'draft';
    }
}
