@extends('admin.layouts.app')
@section('content')
    <div class="row gy-4">
        @foreach ($sections as $key => $section)
            @continue($section['no_selection'] ?? false)
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">{{ __($section['name']) }}</h6>
                        <a href="{{ route('admin.frontend.sections', $key) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bx bx-cog"></i>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
