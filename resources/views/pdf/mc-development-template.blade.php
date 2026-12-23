<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Micro-Credential Development and Approval Template - {{ $application->application_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1f2937; line-height: 1.4; }
        h1 { font-size: 15px; margin: 0 0 4px 0; text-transform: uppercase; }
        h2 { font-size: 12px; margin: 14px 0 6px 0; background: #e5e7eb; padding: 4px 8px; border-left: 3px solid #1d4ed8; }
        .meta { font-size: 10px; color: #4b5563; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        th, td { border: 1px solid #d1d5db; padding: 5px 8px; text-align: left; vertical-align: top; }
        th { width: 32%; background: #f9fafb; font-weight: bold; }
        .note { font-size: 9.5px; color: #374151; margin-top: 14px; padding: 6px 8px; border: 1px solid #cbd5e1; background: #f8fafc; }
    </style>
</head>
<body>
    <h1>Micro-Credential Development and Approval Template</h1>
    <div class="meta">
        Reference: <strong>{{ $application->application_number }}</strong> &nbsp;|&nbsp;
        Category: <strong>{{ $application->microCredentialType?->code }}</strong> &nbsp;|&nbsp;
        Version: <strong>{{ $version?->version_number ?? '—' }}</strong> &nbsp;|&nbsp;
        Status: <strong>{{ ucfirst($application->status) }}</strong>
    </div>

    <!-- A1 -->
    <h2>A1. Basic Offering Information</h2>
    <table>
        <tr>
            <th>Proposal Status</th>
            <td>{{ ucfirst($version?->proposal_status ?? '—') }}</td>
        </tr>
        <tr>
            <th>Micro-Credential Title</th>
            <td>{{ $version?->title ?? '—' }}</td>
        </tr>
        <tr>
            <th>Faculty / PTj</th>
            <td>{{ $version?->faculty_or_ptj ?? '—' }}</td>
        </tr>
        <tr>
            <th>Coordinator / Academic Owner</th>
            <td>{{ $version?->coordinator_name ?: ($application->user?->name ?? '—') }}</td>
        </tr>
        <tr>
            <th>Field / Discipline</th>
            <td>{{ $version?->discipline ?: '—' }}</td>
        </tr>
        <tr>
            <th>Target Group</th>
            <td>{{ $version?->target_group ?? '—' }}</td>
        </tr>
        <tr>
            <th>Delivery Mode</th>
            <td>{{ ucwords(str_replace('_', ' ', $version?->delivery_mode ?? '—')) }}</td>
        </tr>
        <tr>
            <th>Delivery Language</th>
            <td>{{ $version?->delivery_language ?: '—' }}</td>
        </tr>
        <tr>
            <th>Proposed Offering Period</th>
            <td>{{ $version?->proposed_offering_period ?: '—' }}</td>
        </tr>
        <tr>
            <th>Total SLT</th>
            <td>{{ $version?->total_slt ?? '—' }} hours</td>
        </tr>
    </table>

    <!-- A2 & A3 -->
    <h2>A2–A3. Basis, Justification &amp; Category Determination</h2>
    <table>
        <tr>
            <th>Need / Problem to Address (A2)</th>
            <td>{{ $version?->justification ?? '—' }}</td>
        </tr>
        <tr>
            <th>Evidence of Need (A2)</th>
            <td>
                {{ ! empty($version?->need_evidence)
                    ? collect($version->need_evidence)->map(fn ($e) => ucwords(str_replace('_', ' ', $e)))->join(', ')
                    : '—' }}
            </td>
        </tr>
        <tr>
            <th>Added Value of Offering (A2)</th>
            <td>{{ $version?->added_value ?: '—' }}</td>
        </tr>
        <tr>
            <th>Category Justification (A3)</th>
            <td>{{ $version?->category_justification ?: '—' }}</td>
        </tr>
    </table>

    <!-- A7 -->
    <h2>A7. Credential and Recognition</h2>
    <table>
        <tr>
            <th>Credential Awarded &amp; Achievement Level</th>
            <td>
                @forelse ($version?->credentialDetails ?? [] as $cred)
                    <div>
                        <strong>{{ ucwords(str_replace('_', ' ', $cred->credential_type)) }}</strong>
                        — {{ ucwords(str_replace('_', ' ', $cred->achievement_level)) }}
                    </div>
                @empty
                    —
                @endforelse
            </td>
        </tr>
    </table>

    <!-- A4 (UMC only) -->
    @if ($isUmc && $version?->umcModuleDetail)
        @php $umc = $version->umcModuleDetail; @endphp
        <h2>A4. Additional Information for UMC (Modules)</h2>
        <table>
            <tr>
                <th>Parent Program</th>
                <td>{{ $umc->parent_program }}</td>
            </tr>
            <tr>
                <th>Parent Course Code &amp; Name</th>
                <td>{{ $umc->parent_course_code_name }}</td>
            </tr>
            <tr>
                <th>Program Accreditation Status</th>
                <td>{{ $umc->program_accreditation_status }}</td>
            </tr>
            <tr>
                <th>Parent Course Credit / SLT</th>
                <td>{{ $umc->parent_course_credit }} credit / {{ $umc->parent_course_slt }} hours</td>
            </tr>
            <tr>
                <th>Unbundling Model</th>
                <td>{{ ucwords(str_replace('_', ' ', $umc->unbundling_model)) }}</td>
            </tr>
            <tr>
                <th>Number of UMC Modules</th>
                <td>{{ $umc->module_count }}</td>
            </tr>
            <tr>
                <th>SLT Alignment Confirmed</th>
                <td>{{ $umc->slt_alignment_confirmed ? 'Yes' : 'No' }}</td>
            </tr>
        </table>
    @endif

    <!-- A9 -->
    <h2>A9. Academic / Technical Review (CODL)</h2>
    @if ($application->academicReviews->isNotEmpty())
        <table>
            <tr>
                <th>Name / Position</th>
                <th>Decision</th>
                <th>Date</th>
                <th>Notes</th>
            </tr>
            @foreach ($application->academicReviews as $review)
                <tr>
                    <td>{{ $review->reviewer_name_position }}</td>
                    <td>{{ ucwords(str_replace('_', ' ', $review->decision)) }}</td>
                    <td>{{ $review->review_date?->format('d M Y') }}</td>
                    <td>{{ $review->notes ?: '—' }}</td>
                </tr>
            @endforeach
        </table>
    @else
        <p style="margin: 4px 0 8px 0;">Pending CODL Academic / Technical Review.</p>
    @endif

    <!-- A10 -->
    <h2>A10. Document Control and Changes</h2>
    <table>
        <tr>
            <th>Document Number / Version</th>
            <td>{{ $version?->version_number ?? '—' }}</td>
        </tr>
        <tr>
            <th>Effective Date</th>
            <td>{{ $version?->effective_date?->format('d M Y') ?? '—' }}</td>
        </tr>
        <tr>
            <th>Summary of Changes</th>
            <td>{{ $version?->change_summary ?: '—' }}</td>
        </tr>
        <tr>
            <th>Material Change?</th>
            <td>{{ $version?->is_material_change ? 'Yes' : 'No' }}</td>
        </tr>
        @if ($version?->is_material_change)
            <tr>
                <th>Affected Components</th>
                <td>
                    {{ ! empty($version->affected_components)
                        ? collect($version->affected_components)->map(fn ($c) => ucwords(str_replace('_', ' ', $c)))->join(', ')
                        : '—' }}
                </td>
            </tr>
            <tr>
                <th>Follow-up Action</th>
                <td>{{ ucwords(str_replace('_', ' ', $version->follow_up_action ?? '—')) }}</td>
            </tr>
        @endif
    </table>

    <div class="note">
        <strong>Important Note:</strong> Micro-Credential offering approval, credential awarding, ACR preparation, ABC deposit, and credit transfer are distinct processes. Approval at one stage does not automatically grant approval at another.
    </div>
</body>
</html>