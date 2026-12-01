<div class="col-12">
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            @php $active = menuActive('admin.setting.notification.global.email'); @endphp
            <a href="{{ route('admin.setting.notification.global.email') }}" class="d-flex align-items-center gap-3 p-3 border rounded text-body text-decoration-none h-100 {{ $active ? 'border-primary bg-label-primary' : '' }}">
                <span class="avatar-initial rounded bg-label-primary p-2 fs-4"><i class="bx bx-envelope"></i></span>
                <div>
                    <h6 class="mb-0">@lang('Email Template')</h6>
                    <small class="text-muted">@lang('Global email layout')</small>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            @php $active = menuActive('admin.setting.notification.global.sms'); @endphp
            <a href="{{ route('admin.setting.notification.global.sms') }}" class="d-flex align-items-center gap-3 p-3 border rounded text-body text-decoration-none h-100 {{ $active ? 'border-primary bg-label-primary' : '' }}">
                <span class="avatar-initial rounded bg-label-success p-2 fs-4"><i class="bx bx-mobile"></i></span>
                <div>
                    <h6 class="mb-0">@lang('SMS Template')</h6>
                    <small class="text-muted">@lang('Global SMS layout')</small>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            @php $active = menuActive('admin.setting.notification.global.push'); @endphp
            <a href="{{ route('admin.setting.notification.global.push') }}" class="d-flex align-items-center gap-3 p-3 border rounded text-body text-decoration-none h-100 {{ $active ? 'border-primary bg-label-primary' : '' }}">
                <span class="avatar-initial rounded bg-label-warning p-2 fs-4"><i class="bx bx-bell"></i></span>
                <div>
                    <h6 class="mb-0">@lang('Push Notification Template')</h6>
                    <small class="text-muted">@lang('Global push layout')</small>
                </div>
            </a>
        </div>
    </div>
</div>
