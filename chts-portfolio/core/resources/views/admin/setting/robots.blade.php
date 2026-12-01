@extends('admin.layouts.app')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <h5 class="card-header pb-0">@lang('Insert Robots txt')</h5>
                <form method="POST" action="{{ route('admin.setting.robot') }}">
                    @csrf
                    <div class="card-body">
                        <textarea class="form-control" rows="10" name="robots">{{ $fileContent }}</textarea>
                        <button type="submit" class="btn btn-primary mt-3 w-100">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
