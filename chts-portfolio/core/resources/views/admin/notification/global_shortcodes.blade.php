<div class="col-md-12 mb-4">
    <div class="card">
        <h6 class="card-header">@lang('Available Short Codes')</h6>
        <div class="table-responsive text-nowrap">
            <table class="table">
                <thead>
                <tr>
                    <th>@lang('Short Code') </th>
                    <th>@lang('Description')</th>
                </tr>
                </thead>
                <tbody>
                {{-- blade-formatter-disable --}}
                <tr>
                    <td><code>@{{fullname}}</code></td>
                    <td>@lang('Full Name of User')</td>
                </tr>
                <tr>
                    <td><code>@{{username}}</code></td>
                    <td>@lang('Username of User')</td>
                </tr>
                <tr>
                    <td><code>@{{message}}</code></td>
                    <td>@lang('Message')</td>
                </tr>
                @foreach(gs('global_shortcodes') ?? [] as $shortCode => $codeDetails)
                <tr>
                    <td><code>@{{@php echo $shortCode @endphp}}</code></td>
                    <td>{{ __($codeDetails) }}</td>
                </tr>
                @endforeach
                {{-- blade-formatter-enable --}}
                </tbody>
            </table>
        </div>
    </div>
</div>
