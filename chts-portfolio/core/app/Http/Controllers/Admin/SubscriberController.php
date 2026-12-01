<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;

class SubscriberController extends Controller
{
    public function index()
    {
        $pageTitle = 'Newsletter Subscribers';
        $subscribers = Subscriber::searchable(['email'])
            ->dateFilter()
            ->orderBy('id', 'desc')
            ->paginate(getPaginate());

        $query = Subscriber::query();
        $totalSubscribers = (clone $query)->count();
        $todaySubscribers = (clone $query)->whereDate('created_at', now())->count();
        $weekSubscribers  = (clone $query)->where('created_at', '>=', now()->subDays(7))->count();
        $monthSubscribers = (clone $query)->where('created_at', '>=', now()->startOfMonth())->count();

        return view('admin.subscriber.index', compact(
            'pageTitle', 'subscribers', 'totalSubscribers', 'todaySubscribers', 'weekSubscribers', 'monthSubscribers'
        ));
    }

    public function delete($id)
    {
        $subscriber = Subscriber::findOrFail($id);
        $subscriber->delete();

        $notify[] = ['success', 'Subscriber removed successfully'];
        return back()->withNotify($notify);
    }

    public function export()
    {
        $subscribers = Subscriber::searchable(['email'])->dateFilter()->orderBy('id', 'desc')->get();
        $filename = 'subscribers-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($subscribers) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['#', 'Email', 'Subscribed At']);
            foreach ($subscribers as $index => $subscriber) {
                // Prefix formula-like values so spreadsheets never execute them
                $email = preg_match('/^[=+\-@\t\r]/', (string) $subscriber->email) ? "'" . $subscriber->email : $subscriber->email;
                fputcsv($handle, [$index + 1, $email, showDateTime($subscriber->created_at)]);
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
