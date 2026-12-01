@extends('admin.layouts.app')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <h5 class="card-header">@lang('Profile Details')</h5>
                <div class="card-body">
                    <x-image-uploader
                        name="image"
                        id="upload"
                        :image="$admin->image ? getImage(getFilePath('adminProfile').'/'.$admin->image, getFileSize('adminProfile')) : null"
                        form="formProfile"
                        shape="circle"
                        :height="200"
                        :width="200"
                        :help="__('Allowed JPG, JPEG or PNG. Click or drag & drop to upload.')" />
                </div>
                <hr class="my-0">
                <div class="card-body">
                    <form id="formProfile" action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="mb-3 col-md-6">
                                <label for="name" class="form-label">@lang('Name')</label>
                                <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $admin->name) }}" required>
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="email" class="form-label">@lang('Email')</label>
                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $admin->email) }}" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">@lang('Submit')</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
