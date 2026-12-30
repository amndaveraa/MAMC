@extends('layouts.app')

@section('title', 'Supporting Documents')

@section('content')
<h1 class="h4 mb-4">Supporting Documents: {{ $application->application_number }}</h1>
@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

@if ($canEdit)
    <form method="POST" action="{{ route('evidence.store', $application) }}" enctype="multipart/form-data" class="card card-body mb-3">
        @csrf
        <label class="form-label" for="file">PDF, Word, Excel or image, up to 5 MB</label>
        <div class="input-group">
            <input type="file" class="form-control" id="file" name="file" required>
            <button class="btn btn-primary">Upload</button>
        </div>
    </form>
@endif

<ul class="list-group">
    @forelse ($files as $file)
        <li class="list-group-item d-flex justify-content-between">
            <a href="{{ route('evidence.download', [$application, $file->id]) }}">{{ $file->original_name }}</a>
            @if ($canEdit)
                <form method="POST" action="{{ route('evidence.destroy', [$application, $file->id]) }}" onsubmit="return confirm('Remove this file?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Remove</button>
                </form>
            @endif
        </li>
    @empty
        <li class="list-group-item text-muted">No documents uploaded.</li>
    @endforelse
</ul>
@endsection
