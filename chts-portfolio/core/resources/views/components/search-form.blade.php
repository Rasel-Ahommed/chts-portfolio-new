@props([
    'keySearch' => 'yes',
    'dateSearch' => 'no',
    'searchName' => 'search',
    'searchLabel' => 'Search',
    'searchPlaceholder' => 'Search...',
])

<form method="GET">
    <div class="row g-3">
        @if ($keySearch == 'yes')
            <x-search-key-field name="{{ $searchName }}" label="{{ $searchLabel }}" placeholder="{{ $searchPlaceholder }}" />
        @endif

        {{ $slot }}

        @if ($dateSearch == 'yes')
            <x-search-date-field />
        @endif

        <div class="col-md-3 align-self-end">
            <button type="submit" class="btn btn-primary w-100"><i class="bx bx-filter-alt me-1"></i> @lang('Filter')</button>
        </div>
    </div>
</form>

@push('style-lib')
    <link href="{{ asset('assets/global/css/select2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/global/css/select2-bs5-theme.css') }}" rel="stylesheet">
    @if ($dateSearch == 'yes')
        <link rel="stylesheet" href="{{ asset('assets/admin/css/daterangepicker.css') }}">
    @endif
@endpush

@push('script')
    <script src="{{ asset('assets/global/js/select2.min.js') }}"></script>
    @if ($dateSearch == 'yes')
        <script src="{{ asset('assets/admin/js/moment.min.js') }}"></script>
        <script src="{{ asset('assets/admin/js/daterangepicker.min.js') }}"></script>
    @endif
    <script>
        (function ($) {
            "use strict";

            $('.search-select-field').each(function () {
                if ($(this).hasClass('select2-hidden-accessible')) return;
                if (!$(this).parent().hasClass('position-relative')) {
                    $(this).wrap('<div class="position-relative"></div>');
                }
                $(this).select2({
                    dropdownParent: $(this).parent()
                });
            });

            $('.date-range').each(function () {
                if ($(this).data('daterangepicker')) return;
                var $input = $(this);

                $input.daterangepicker({
                    autoUpdateInput: false,
                    locale: { cancelLabel: 'Clear' },
                    showDropdowns: true,
                    ranges: {
                        'Today': [moment(), moment()],
                        'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                        'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                        'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                        'This Month': [moment().startOf('month'), moment().endOf('month')],
                        'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                    },
                    maxDate: moment()
                });

                $input.on('apply.daterangepicker', function (event, picker) {
                    $(this).val(picker.startDate.format('MMMM DD, YYYY') + ' - ' + picker.endDate.format('MMMM DD, YYYY'));
                });

                $input.on('cancel.daterangepicker', function () {
                    $(this).val('');
                });

                if ($input.val()) {
                    var dateRange = $input.val().split(' - ');
                    $input.data('daterangepicker').setStartDate(new Date(dateRange[0]));
                    $input.data('daterangepicker').setEndDate(new Date(dateRange[1]));
                }
            });
        })(jQuery);
    </script>
@endpush
