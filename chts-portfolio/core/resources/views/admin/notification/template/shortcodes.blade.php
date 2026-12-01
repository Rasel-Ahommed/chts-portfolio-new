<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card">
            <h6 class="card-header">@lang('Available Short Codes')</h6>
            <div class="table-responsive text-nowrap">
                <table class="table">
                    <thead>
                    <tr>
                        <th>@lang('Short Code')</th>
                        <th>@lang('Description')</th>
                    </tr>
                    </thead>
                    <tbody>
                        @foreach($template->shortcodes ?? [] as $shortcode => $key)
                        <tr>
                            {{-- blade-formatter-disable --}}
                            <td><code>@php echo "{{". $shortcode ."}}"  @endphp</code></td>
                            {{-- blade-formatter-enable --}}
                            <td>{{ __($key) }}</td>
                        </tr>
                        @endforeach
                        @foreach(gs('global_shortcodes') ?? [] as $shortCode => $codeDetails)
                        <tr>
                            {{-- blade-formatter-disable --}}
                            <td><code>@{{@php echo $shortCode @endphp}}</code></td>
                            {{-- blade-formatter-enable --}}
                            <td>{{ __($codeDetails) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div><!-- card end -->
    </div>
</div>
