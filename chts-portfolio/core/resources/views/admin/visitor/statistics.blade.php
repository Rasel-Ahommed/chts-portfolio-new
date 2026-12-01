@extends('admin.layouts.app')

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-12 d-flex justify-content-end">
            <a href="{{ route('admin.visitors.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bx bx-list-ul me-1"></i> @lang('All Visitors')
            </a>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-1">@lang('Visitors by Country')</h5>
                    <small class="text-muted">@lang('Top 5 countries by visit count')</small>
                </div>
                <div class="card-body p-4 pt-2">
                    @if ($countries->isEmpty())
                        <div class="text-center text-muted py-5">@lang('No data yet')</div>
                    @else
                        <div id="countriesChart"></div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-1">@lang('Visitors by Browser')</h5>
                    <small class="text-muted">@lang('Top 5 browsers by visit count')</small>
                </div>
                <div class="card-body p-4 pt-2">
                    @if ($browsers->isEmpty())
                        <div class="text-center text-muted py-5">@lang('No data yet')</div>
                    @else
                        <div id="browsersChart"></div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <h5 class="mb-1">@lang('Visits')</h5>
                        <small class="text-muted">
                            @if ($selectedMonth)
                                {{ $months->firstWhere('value', $selectedMonth)['label'] }} {{ $selectedYear }} &middot; @lang('per day')
                            @else
                                {{ $selectedYear }} &middot; @lang('per month')
                            @endif
                        </small>
                    </div>
                    <form method="GET" class="d-flex gap-2">
                        <select name="month" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">@lang('All Months')</option>
                            @foreach ($months as $month)
                                <option value="{{ $month['value'] }}" @selected($selectedMonth == $month['value'])>{{ __($month['label']) }}</option>
                            @endforeach
                        </select>
                        <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
                            @foreach ($years as $year)
                                <option value="{{ $year }}" @selected($selectedYear == $year)>{{ $year }}</option>
                            @endforeach
                        </select>
                        <noscript><button type="submit" class="btn btn-primary btn-sm">@lang('Filter')</button></noscript>
                    </form>
                </div>
                <div class="card-body">
                    <div id="dailyVisitsChart"></div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
    <style>
        #countriesChart .apexcharts-bar-area,
        #browsersChart .apexcharts-bar-area {
            filter: drop-shadow(0 2px 4px rgba(67, 89, 113, 0.08));
        }
    </style>
@endpush

@push('script')
    <script>
        (function () {
            "use strict";

            var headingColor = config.colors.headingColor;
            var axisColor = config.colors.axisColor;
            var borderColor = config.colors.borderColor;
            var primaryColor = config.colors.primary;

            function renderHorizontalBar(selector, categories, values) {
                var el = document.querySelector(selector);
                if (!el) return;

                var chart = new ApexCharts(el, {
                    series: [{
                        name: '@lang('Visits')',
                        data: values
                    }],
                    chart: {
                        type: 'bar',
                        height: Math.max(300, categories.length * 66),
                        toolbar: { show: false },
                        fontFamily: 'Public Sans',
                        animations: { easing: 'easeinout', speed: 400 }
                    },
                    plotOptions: {
                        bar: {
                            horizontal: true,
                            borderRadius: 15,
                            startingShape: 'rounded',
                            endingShape: 'rounded',
                            barHeight: '52%',
                            colors: {
                                backgroundBarColors: ['#f1f0ff'],
                                backgroundBarOpacity: 1,
                                backgroundBarRadius: 15
                            },
                            dataLabels: { position: 'center' }
                        }
                    },
                    colors: [primaryColor],
                    legend: { show: false },
                    dataLabels: {
                        enabled: true,
                        style: { colors: ['#fff'], fontSize: '13px', fontWeight: 700 },
                        formatter: function (val) { return Math.round(val); }
                    },
                    grid: {
                        show: false,
                        padding: { top: 10, bottom: 0, left: 12, right: 28 }
                    },
                    xaxis: {
                        categories: categories,
                        min: 0,
                        forceNiceScale: true,
                        labels: {
                            style: { fontSize: '12.5px', colors: axisColor },
                            formatter: function (val) { return Math.round(val); }
                        },
                        axisBorder: { show: false },
                        axisTicks: { show: false }
                    },
                    yaxis: {
                        labels: {
                            style: { fontSize: '13px', colors: headingColor, fontWeight: 500 },
                            offsetX: -4
                        }
                    },
                    tooltip: {
                        y: { formatter: function (val) { return Math.round(val) + ' @lang('visits')'; } }
                    }
                });
                chart.render();
            }

            @if ($countries->isNotEmpty())
                renderHorizontalBar('#countriesChart', @json($countries->pluck('country')), @json($countries->pluck('total')));
            @endif

            @if ($browsers->isNotEmpty())
                renderHorizontalBar('#browsersChart', @json($browsers->pluck('browser')), @json($browsers->pluck('total')));
            @endif

            var visitSeries = @json($visitSeries);
            var visitLabels = @json($visitLabels);
            var lastIndex = visitSeries.length - 1;

            var dailyVisitsChartEl = document.querySelector('#dailyVisitsChart');
            var dailyVisitsChart = new ApexCharts(dailyVisitsChartEl, {
                series: [{
                    name: '@lang('Visits')',
                    data: visitSeries
                }],
                chart: {
                    type: 'area',
                    height: 320,
                    parentHeightOffset: 0,
                    toolbar: { show: false },
                    fontFamily: 'Public Sans'
                },
                colors: [primaryColor],
                stroke: {
                    width: 3,
                    curve: 'smooth'
                },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.45,
                        opacityTo: 0,
                        stops: [0, 90, 100]
                    }
                },
                markers: {
                    size: 0,
                    strokeColors: config.colors.white,
                    strokeWidth: 2,
                    discrete: [{
                        seriesIndex: 0,
                        dataPointIndex: lastIndex,
                        fillColor: config.colors.white,
                        strokeColor: primaryColor,
                        size: 6,
                        shape: 'circle'
                    }],
                    hover: { size: 7 }
                },
                dataLabels: {
                    enabled: false
                },
                grid: {
                    borderColor: borderColor,
                    strokeDashArray: 4,
                    xaxis: { lines: { show: false } },
                    yaxis: { lines: { show: true } }
                },
                xaxis: {
                    categories: visitLabels,
                    labels: {
                        style: { fontSize: '12px', colors: axisColor },
                        rotate: visitLabels.length > 15 ? -45 : 0,
                        hideOverlappingLabels: true
                    },
                    tickAmount: visitLabels.length > 15 ? 10 : undefined,
                    axisBorder: { show: false },
                    axisTicks: { show: false }
                },
                yaxis: {
                    labels: {
                        style: { fontSize: '13px', colors: axisColor },
                        formatter: function (val) { return Math.round(val); }
                    }
                },
                tooltip: {
                    y: { formatter: function (val) { return Math.round(val) + ' @lang('visits')'; } }
                }
            });
            dailyVisitsChart.render();
        })();
    </script>
@endpush
