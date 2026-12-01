<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Contact;

class ContactController extends Controller
{
    public function index()
    {
        $pageTitle = 'All Messages';
        $contacts = $this->contactData();
        return view('admin.contact.index', compact('pageTitle', 'contacts') + $this->summary());
    }

    public function unread()
    {
        $pageTitle = 'Unread Messages';
        $contacts = $this->contactData('unread');
        return view('admin.contact.index', compact('pageTitle', 'contacts') + $this->summary());
    }

    public function replied()
    {
        $pageTitle = 'Replied Messages';
        $contacts = $this->contactData('replied');
        return view('admin.contact.index', compact('pageTitle', 'contacts') + $this->summary());
    }

    protected function contactData($scope = null)
    {
        if ($scope) {
            $contacts = Contact::$scope();
        } else {
            $contacts = Contact::query();
        }

        return $contacts->searchable(['name', 'email', 'subject'])
            ->dateFilter()
            ->orderBy('id', 'desc')
            ->paginate(getPaginate());
    }

    protected function summary()
    {
        $query = Contact::query();

        return [
            'totalMessages'   => (clone $query)->count(),
            'unreadMessages'  => (clone $query)->unread()->count(),
            'repliedMessages' => (clone $query)->replied()->count(),
            'todayMessages'   => (clone $query)->whereDate('created_at', now())->count(),
        ];
    }

    public function details($id)
    {
        $contact = Contact::findOrFail($id);
        $pageTitle = 'Message from ' . $contact->name;

        if ($contact->status == Status::CONTACT_UNREAD) {
            $contact->status = Status::CONTACT_READ;
            $contact->save();
        }

        return view('admin.contact.details', compact('pageTitle', 'contact'));
    }

    public function markReplied($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->status = Status::CONTACT_REPLIED;
        $contact->save();

        $notify[] = ['success', 'Message marked as replied'];
        return back()->withNotify($notify);
    }

    public function delete($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        $notify[] = ['success', 'Message deleted successfully'];
        return to_route('admin.contact.index')->withNotify($notify);
    }
}
