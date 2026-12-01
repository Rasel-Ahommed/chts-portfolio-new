<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visitor;
use Carbon\Carbon;

class VisitorController extends Controller
{
    public function index()
    {
        $pageTitle = 'Visitors';
        $visitors = Visitor::searchable(['ip'])
            ->filter(['country', 'city', 'isp', 'browser'])
            ->dateFilter()
            ->orderBy('id', 'desc')
            ->paginate(getPaginate());

        $totalVisits = Visitor::count();
        $uniqueVisitors = Visitor::distinct('ip')->count('ip');

        $activeDays = Visitor::selectRaw('COUNT(DISTINCT DATE(created_at)) as days')->value('days') ?: 1;
        $averagePerDay = round($totalVisits / $activeDays, 1);

        $topCountry = Visitor::select('country')
            ->whereNotNull('country')
            ->groupBy('country')
            ->orderByRaw('COUNT(*) DESC')
            ->limit(1)
            ->value('country');

        $countryOptions = Visitor::whereNotNull('country')->distinct()->orderBy('country')->pluck('country');
        $cityOptions = Visitor::whereNotNull('city')->distinct()->orderBy('city')->pluck('city');
        $ispOptions = Visitor::whereNotNull('isp')->distinct()->orderBy('isp')->pluck('isp');
        $browserOptions = Visitor::whereNotNull('browser')->distinct()->orderBy('browser')->pluck('browser');

        return view('admin.visitor.index', compact(
            'pageTitle', 'visitors', 'totalVisits', 'uniqueVisitors', 'averagePerDay', 'topCountry',
            'countryOptions', 'cityOptions', 'ispOptions', 'browserOptions'
        ));
    }

    public function statistics()
    {
        $pageTitle = 'Visitor Statistics';

        $countries = Visitor::select('country')
            ->selectRaw('COUNT(*) as total')
            ->whereNotNull('country')
            ->groupBy('country')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $browsers = Visitor::select('browser')
            ->selectRaw('COUNT(*) as total')
            ->whereNotNull('browser')
            ->groupBy('browser')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $selectedYear = (int) (request('year') ?: now()->year);
        $selectedMonth = request()->filled('month') ? max(1, min(12, (int) request('month'))) : null;

        if ($selectedMonth) {
            $startOfMonth = Carbon::create($selectedYear, $selectedMonth, 1)->startOfMonth();
            $endOfMonth = $startOfMonth->copy()->endOfMonth();

            $dailyRaw = Visitor::selectRaw('DATE(created_at) as ymd')
                ->selectRaw('COUNT(*) as total')
                ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
                ->groupBy('ymd')
                ->pluck('total', 'ymd');

            $visitLabels = [];
            $visitSeries = [];
            $cursor = $startOfMonth->copy();
            while ($cursor->lte($endOfMonth)) {
                $visitLabels[] = $cursor->format('d M');
                $visitSeries[] = (int) ($dailyRaw[$cursor->format('Y-m-d')] ?? 0);
                $cursor->addDay();
            }
        } else {
            $startOfYear = Carbon::create($selectedYear, 1, 1)->startOfYear();
            $endOfYear = $startOfYear->copy()->endOfYear();

            $monthlyRaw = Visitor::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as ym")
                ->selectRaw('COUNT(*) as total')
                ->whereBetween('created_at', [$startOfYear, $endOfYear])
                ->groupBy('ym')
                ->pluck('total', 'ym');

            $visitLabels = [];
            $visitSeries = [];
            for ($m = 1; $m <= 12; $m++) {
                $key = sprintf('%04d-%02d', $selectedYear, $m);
                $visitLabels[] = Carbon::create($selectedYear, $m, 1)->format('M');
                $visitSeries[] = (int) ($monthlyRaw[$key] ?? 0);
            }
        }

        $months = collect(range(1, 12))->map(function ($m) {
            return ['value' => $m, 'label' => Carbon::create()->month($m)->format('F')];
        });
        $years = collect(range(now()->year, now()->year - 4));

        return view('admin.visitor.statistics', compact(
            'pageTitle', 'countries', 'browsers',
            'visitLabels', 'visitSeries', 'months', 'years', 'selectedMonth', 'selectedYear'
        ));
    }
}
