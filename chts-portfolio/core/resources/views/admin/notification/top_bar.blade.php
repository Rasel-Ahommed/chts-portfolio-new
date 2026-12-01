<ul class="nav nav-tabs mb-4" role="tablist">
    <li class="nav-item" role="presentation">
        <a href="{{ route('admin.setting.notification.global.email') }}" class="nav-link {{ menuActive(['admin.setting.notification.global.email','admin.setting.notification.global.sms','admin.setting.notification.global.push']) }}">
            <i class="bx bx-globe"></i> @lang('Global Template')
        </a>
    </li>
    <li class="nav-item" role="presentation">
        <a href="{{ route('admin.setting.notification.email') }}" class="nav-link {{ menuActive('admin.setting.notification.email') }}">
            <i class="bx bx-envelope"></i> @lang('Email Setting')
        </a>
    </li>
    <li class="nav-item" role="presentation">
        <a href="{{ route('admin.setting.notification.sms') }}" class="nav-link {{ menuActive('admin.setting.notification.sms') }}">
            <i class="bx bx-mobile"></i> @lang('SMS Setting')
        </a>
    </li>
    <li class="nav-item" role="presentation">
        <a href="{{ route('admin.setting.notification.push') }}" class="nav-link {{ menuActive('admin.setting.notification.push') }}">
            <i class="bx bx-bell"></i> @lang('Push Notification Setting')
        </a>
    </li>
    <li class="nav-item" role="presentation">
        <a href="{{ route('admin.setting.notification.templates') }}" class="nav-link {{ menuActive(['admin.setting.notification.templates','admin.setting.notification.template.edit']) }}">
            <i class="bx bx-list-ul"></i> @lang('Notification Templates')
        </a>
    </li>
</ul>
