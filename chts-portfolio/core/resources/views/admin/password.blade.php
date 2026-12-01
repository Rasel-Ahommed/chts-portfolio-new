@extends('admin.layouts.app')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <h5 class="card-header">@lang('Password Setting')</h5>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.password.update') }}">
                        @csrf
                        <div class="row">
                            <div class="mb-3 col-md-6 form-password-toggle">
                                <label for="old_password" class="form-label">@lang('Old Password')</label>
                                <div class="input-group input-group-merge">
                                    <input type="password" class="form-control" id="old_password" name="old_password" placeholder="..........">
                                    <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="mb-3 col-md-6 form-password-toggle">
                                <label for="password" class="form-label">@lang('New Password')</label>
                                <div class="input-group input-group-merge">
                                    <input type="password" class="form-control" id="password" name="password" placeholder="..........">
                                    <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                </div>
                            </div>
                            <div class="mb-3 col-md-6 form-password-toggle">
                                <label for="password_confirmation" class="form-label">@lang('Confirm Password')</label>
                                <div class="input-group input-group-merge">
                                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="..........">
                                    <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">@lang('Submit')</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
