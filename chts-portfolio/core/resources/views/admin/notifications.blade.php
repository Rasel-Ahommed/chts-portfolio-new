@extends('admin.layouts.app')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-end gap-2 mb-3">
                @if ($hasUnread)
                    <a href="{{ route('admin.notifications.read.all') }}" class="btn btn-outline-primary btn-sm">
                        <i class="bx bx-check"></i> @lang('Mark All as Read')
                    </a>
                @endif
                @if ($hasNotification)
                    <button type="button" class="btn btn-outline-danger btn-sm confirmationBtn"
                        data-question="@lang('Are you sure to delete all notifications?')"
                        data-action="{{ route('admin.notifications.delete.all') }}">
                        <i class="bx bx-trash"></i> @lang('Delete all Notification')
                    </button>
                @endif
            </div>

            @forelse ($notifications as $notification)
                <div class="card mb-2 {{ $notification->is_read == \App\Constants\Status::NO ? 'border-primary' : '' }}">
                    <div class="card-body d-flex justify-content-between align-items-center py-3">
                        <a href="{{ route('admin.notification.read', $notification->id) }}" class="text-body flex-grow-1">
                            <h6 class="mb-1">{{ __($notification->title) }}</h6>
                            <small class="text-muted"><i class="bx bx-time-five"></i> {{ diffForHumans($notification->created_at) }}</small>
                        </a>
                        <button type="button" class="btn btn-sm btn-outline-danger confirmationBtn"
                            data-question="@lang('Are you sure to delete the notification?')"
                            data-action="{{ route('admin.notifications.delete.single', $notification->id) }}">
                            <i class="bx bx-trash"></i>
                        </button>
                    </div>
                </div>
            @empty
                <div class="card">
                    <div class="card-body text-center py-5">
                        <img src="{{ getImage('assets/images/empty_list.png') }}" alt="empty" height="120">
                        <h5 class="text-muted mt-3">@lang('No notification found.')</h5>
                    </div>
                </div>
            @endforelse

            <div class="mt-3">
                {{ paginateLinks($notifications) }}
            </div>
        </div>
    </div>

    <x-confirmation-modal />
@endsection
