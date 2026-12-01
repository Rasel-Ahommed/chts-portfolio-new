<div class="col-12">
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            @php $active = request()->route('type') == 'email'; @endphp
            <a href="{{ route('admin.setting.notification.template.edit',['email',$template->id]) }}" class="d-flex align-items-center gap-3 p-3 border rounded text-body text-decoration-none h-100 {{ $active ? 'border-primary bg-label-primary' : '' }}">
                <span class="avatar-initial rounded bg-label-primary p-2 fs-4"><i class="bx bx-envelope"></i></span>
                <div>
                    <h6 class="mb-0">@lang('Email Template')</h6>
                    <small class="text-muted">@if($template->email_status) @lang('Enabled') @else @lang('Disabled') @endif</small>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            @php $active = request()->route('type') == 'sms'; @endphp
            <a href="{{ route('admin.setting.notification.template.edit',['sms',$template->id]) }}" class="d-flex align-items-center gap-3 p-3 border rounded text-body text-decoration-none h-100 {{ $active ? 'border-primary bg-label-primary' : '' }}">
                <span class="avatar-initial rounded bg-label-success p-2 fs-4"><i class="bx bx-mobile"></i></span>
                <div>
                    <h6 class="mb-0">@lang('SMS Template')</h6>
                    <small class="text-muted">@if($template->sms_status) @lang('Enabled') @else @lang('Disabled') @endif</small>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            @php $active = request()->route('type') == 'push'; @endphp
            <a href="{{ route('admin.setting.notification.template.edit',['push',$template->id]) }}" class="d-flex align-items-center gap-3 p-3 border rounded text-body text-decoration-none h-100 {{ $active ? 'border-primary bg-label-primary' : '' }}">
                <span class="avatar-initial rounded bg-label-warning p-2 fs-4"><i class="bx bx-bell"></i></span>
                <div>
                    <h6 class="mb-0">@lang('Push Notification Template')</h6>
                    <small class="text-muted">@if($template->push_status) @lang('Enabled') @else @lang('Disabled') @endif</small>
                </div>
            </a>
        </div>
    </div>
</div>
