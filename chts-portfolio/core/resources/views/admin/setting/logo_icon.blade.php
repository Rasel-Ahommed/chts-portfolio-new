@extends('admin.layouts.app')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <h5 class="card-header">@lang('Logo & Favicon')</h5>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.setting.logo.icon') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label d-block">@lang('Logo')</label>
                                <x-image-uploader
                                    name="logo"
                                    id="logo"
                                    :image="siteLogo()"
                                    accept="image/png, image/jpeg"
                                    :help="__('Allowed JPG, JPEG or PNG.')" />
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label d-block">@lang('Favicon')</label>
                                <x-image-uploader
                                    name="favicon"
                                    id="favicon"
                                    :image="file_exists(getFilePath('logoIcon').'/favicon.png') ? siteFavicon() : null"
                                    accept="image/png"
                                    :help="__('Allowed PNG only.')" />
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">@lang('Submit')</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
