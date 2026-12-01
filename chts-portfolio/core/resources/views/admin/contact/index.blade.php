@extends('admin.layouts.app')

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('admin.contact.index') }}" class="card h-100 text-body">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="avatar-initial rounded bg-label-primary p-3 fs-4"><i class="bx bx-envelope"></i></span>
                    <div>
                        <span class="d-block text-muted">@lang('Total Messages')</span>
                        <h4 class="mb-0">{{ $totalMessages }}</h4>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('admin.contact.unread') }}" class="card h-100 text-body">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="avatar-initial rounded bg-label-warning p-3 fs-4"><i class="bx bx-envelope-open"></i></span>
                    <div>
                        <span class="d-block text-muted">@lang('Unread')</span>
                        <h4 class="mb-0">{{ $unreadMessages }}</h4>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('admin.contact.replied') }}" class="card h-100 text-body">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="avatar-initial rounded bg-label-success p-3 fs-4"><i class="bx bx-reply"></i></span>
                    <div>
                        <span class="d-block text-muted">@lang('Replied')</span>
                        <h4 class="mb-0">{{ $repliedMessages }}</h4>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="avatar-initial rounded bg-label-info p-3 fs-4"><i class="bx bx-calendar"></i></span>
                    <div>
                        <span class="d-block text-muted">@lang('Received Today')</span>
                        <h4 class="mb-0">{{ $todayMessages }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <x-search-form key-search="yes" date-search="yes" search-name="search" search-label="Search" search-placeholder="Name, email or subject" />
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="table-responsive text-nowrap">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>@lang('Sender')</th>
                                <th>@lang('Subject')</th>
                                <th>@lang('Budget')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Received')</th>
                                <th class="text-end">@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($contacts as $contact)
                                <tr class="{{ $contact->status == \App\Constants\Status::CONTACT_UNREAD ? 'contact-unread' : '' }}">
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <span class="avatar-initial rounded-circle bg-label-primary contact-avatar">{{ mb_strtoupper(mb_substr($contact->name, 0, 1)) }}</span>
                                            <div>
                                                <span class="fw-medium d-block">{{ $contact->name }}</span>
                                                <small class="text-muted">{{ $contact->email }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="d-block text-truncate contact-subject" title="{{ $contact->subject }}">{{ $contact->subject }}</span>
                                        <small class="text-muted d-block text-truncate contact-subject">{{ \Illuminate\Support\Str::limit($contact->message, 60) }}</small>
                                    </td>
                                    <td>{{ $contact->budget ?: __('N/A') }}</td>
                                    <td>@php echo $contact->statusBadge @endphp</td>
                                    <td>
                                        {{ showDateTime($contact->created_at) }}
                                        <br>
                                        <small class="text-muted">{{ diffForHumans($contact->created_at) }}</small>
                                    </td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-2">
                                            <a href="{{ route('admin.contact.details', $contact->id) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="bx bx-show"></i> @lang('View')
                                            </a>
                                            <button type="button" class="btn btn-sm btn-outline-danger confirmationBtn"
                                                data-question="@lang('Are you sure to delete this message?')"
                                                data-action="{{ route('admin.contact.delete', $contact->id) }}">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <img src="{{ getImage('assets/images/empty_list.png') }}" alt="@lang('No data')" class="mb-3" style="max-width: 180px;">
                                        <p class="mb-0 text-muted">@lang('No messages found.')</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($contacts->hasPages())
                    <div class="card-footer">
                        {{ paginateLinks($contacts) }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <x-confirmation-modal />
@endsection

@push('style')
    <style>
        .contact-avatar {
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            flex-shrink: 0;
        }

        .contact-subject {
            max-width: 280px;
        }

        .contact-unread td {
            background-color: rgba(105, 108, 255, .04);
        }

        .contact-unread .fw-medium,
        .contact-unread .contact-subject:first-child {
            font-weight: 700 !important;
        }
    </style>
@endpush
