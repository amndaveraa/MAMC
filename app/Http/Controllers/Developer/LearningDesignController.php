<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\LearningActivity;
use App\Models\LearningContent;
use App\Models\LearningOutcome;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LearningDesignController extends Controller
{
    private const STEPS = ['outcomes', 'content', 'activities', 'assessment'];

    private function context(Request $request, Application $application, string $step)
    {
        abort_unless($application->user_id === $request->user()->id, 403);
        abort_unless(in_array($step, self::STEPS, true), 404);
        $version = $application->versions()->latest('id')->firstOrFail();
        return [$version, $application->load('microCredentialType')];
    }

    public function edit(Request $request, Application $application, string $step)
    {
        [$version, $application] = $this->context($request, $application, $step);
        $outcomes = $version->learningOutcomes()->orderBy('sort_order')->get();
        $contents = $version->learningContents()->with('learningActivities')->orderBy('sort_order')->get();
        $assessments = $version->assessments()->orderBy('sort_order')->get();
        return view('developer.applications.learning-design', compact('application', 'version', 'step', 'outcomes', 'contents', 'assessments'));
    }

    public function save(Request $request, Application $application, string $step)
    {
        [$version] = $this->context($request, $application, $step);
        $next = self::STEPS[min(array_search($step, self::STEPS, true) + 1, count(self::STEPS) - 1)];
        $validated = match ($step) {
            'outcomes' => $request->validate(['outcomes' => ['required','array','min:1'], 'outcomes.*.description' => ['required','string','max:2000']]),
            'content' => $request->validate(['contents' => ['required','array','min:1'], 'contents.*.topic' => ['required','string','max:255'], 'contents.*.description' => ['nullable','string','max:5000']]),
            'activities' => $request->validate(['activities' => ['required','array','min:1'], 'activities.*.content_index' => ['required','integer','min:0'], 'activities.*.activity_name' => ['required','string','max:255'], 'activities.*.activity_type' => ['required','string','max:100'], 'activities.*.description' => ['nullable','string','max:5000'], 'activities.*.delivery_mode' => ['required','in:face_to_face,online,blended,other'], 'activities.*.slt_hours' => ['required','numeric','gt:0','max:99999']]),
            'assessment' => $request->validate(['assessments' => ['required','array','min:1'], 'assessments.*.assessment_name' => ['required','string','max:255'], 'assessments.*.assessment_type' => ['required','string','max:100'], 'assessments.*.description' => ['nullable','string','max:5000'], 'assessments.*.weightage' => ['nullable','numeric','min:0','max:100'], 'assessments.*.passing_criteria' => ['nullable','string','max:2000'], 'assessments.*.slt_hours' => ['required','numeric','min:0','max:99999']]),
        };

        DB::transaction(function () use ($step, $validated, $version) {
            if ($step === 'outcomes') {
                foreach ($version->learningOutcomes as $oldOutcome) {
                    $oldOutcome->parentCourseOutcomes()->detach();
                    $oldOutcome->modules()->detach();
                    $oldOutcome->learningContents()->detach();
                    $oldOutcome->learningActivities()->detach();
                    $oldOutcome->assessments()->detach();
                }
                $version->learningOutcomes()->delete();
                foreach ($validated['outcomes'] as $i => $row) $version->learningOutcomes()->create(['outcome_code' => 'LO'.($i+1), 'description' => $row['description'], 'sort_order' => $i+1]);
            } elseif ($step === 'content') {
                // Activities are children of content; remove them before replacing topics.
                $version->learningContents()->with('learningActivities')->get()->each(function ($c) {
                    $c->learningOutcomes()->detach();
                    $c->learningActivities->each(function ($activity) { $activity->learningOutcomes()->detach(); });
                    $c->learningActivities()->delete();
                });
                $version->learningContents()->delete();
                foreach ($validated['contents'] as $i => $row) $version->learningContents()->create(['topic' => $row['topic'], 'description' => $row['description'] ?? null, 'sort_order' => $i+1]);
            } elseif ($step === 'activities') {
                $contents = $version->learningContents()->orderBy('sort_order')->get();
                if ($contents->isEmpty()) throw ValidationException::withMessages(['activities' => 'Save at least one learning content topic before adding activities.']);
                $contents->each(function ($c) { $c->learningActivities->each(function ($activity) { $activity->learningOutcomes()->detach(); }); $c->learningActivities()->delete(); });
                foreach ($validated['activities'] as $i => $row) {
                    if (!isset($contents[$row['content_index']])) throw ValidationException::withMessages(['activities' => 'An activity refers to an invalid learning topic.']);
                    $contents[$row['content_index']]->learningActivities()->create(['activity_name'=>$row['activity_name'],'activity_type'=>$row['activity_type'],'description'=>$row['description'] ?? null,'delivery_mode'=>$row['delivery_mode'],'slt_hours'=>$row['slt_hours'],'sort_order'=>$i+1]);
                }
            } else {
                $version->assessments->each(fn ($assessment) => $assessment->learningOutcomes()->detach());
                $version->assessments()->delete();
                foreach ($validated['assessments'] as $i => $row) $version->assessments()->create(['assessment_name'=>$row['assessment_name'],'assessment_type'=>$row['assessment_type'],'description'=>$row['description'] ?? null,'weightage'=>$row['weightage'] ?? null,'passing_criteria'=>$row['passing_criteria'] ?? null,'slt_hours'=>$row['slt_hours'],'sort_order'=>$i+1]);
            }
        });

        $message = ucfirst($step).' saved successfully.';
        $target = $request->input('action') === 'continue' ? $next : $step;
        return redirect()->route('developer.applications.learning-design.edit', [$application->id, $target])->with('success', $message);
    }
}
