@extends('admin.layouts.app')

@section('content')
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.contact.index') }}" class="btn btn-sm btn-outline-primary">
            <i class="bx bx-arrow-back"></i> @lang('Back to Messages')
        </a>
    </div>

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card h-100">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-start gap-3">
                    <div>
                        <h5 class="mb-1">{{ $contact->subject }}</h5>
                        <small class="text-muted"><i class="bx bx-time-five"></i> {{ showDateTime($contact->created_at) }} ({{ diffForHumans($contact->created_at) }})</small>
                    </div>
                    @php echo $contact->statusBadge @endphp
                </div>
                <div class="card-body">
                    <div class="contact-message p-4 rounded">{!! nl2br(e($contact->message)) !!}</div>
                </div>
                <div class="card-footer d-flex flex-wrap gap-2">
                    <a href="mailto:{{ $contact->email }}?subject={{ rawurlencode('Re: ' . $contact->subject) }}" class="btn btn-primary">
                        <i class="bx bx-reply me-1"></i> @lang('Reply via Email')
                    </a>
                    @if ($contact->status != \App\Constants\Status::CONTACT_REPLIED)
                        <form action="{{ route('admin.contact.mark.replied', $contact->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-success">
                                <i class="bx bx-check-double me-1"></i> @lang('Mark as Replied')
                            </button>
                        </form>
                    @endif
                    <button type="button" class="btn btn-outline-danger confirmationBtn ms-auto"
                        data-question="@lang('Are you sure to delete this message?')"
                        data-action="{{ route('admin.contact.delete', $contact->id) }}">
                        <i class="bx bx-trash me-1"></i> @lang('Delete')
                    </button>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0">@lang('Sender Information')</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <span class="avatar-initial rounded-circle bg-label-primary contact-avatar-lg">{{ mb_strtoupper(mb_substr($contact->name, 0, 1)) }}</span>
                        <div>
                            <h6 class="mb-0">{{ $contact->name }}</h6>
                            <a href="mailto:{{ $contact->email }}" class="small">{{ $contact->email }}</a>
                        </div>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">@lang('Budget')</span>
                            <span class="fw-medium">{{ $contact->budget ?: __('N/A') }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">@lang('IP Address')</span>
                            <span class="fw-medium">{{ $contact->ip ?: __('N/A') }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">@lang('Received')</span>
                            <span class="fw-medium">{{ showDateTime($contact->created_at) }}</span>
                        </li>
                        <li class="list-group-item px-0">
                            <span class="text-muted d-block mb-1">@lang('Device / Browser')</span>
                            <small class="text-break">{{ $contact->user_agent ?: __('N/A') }}</small>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <x-confirmation-modal />
@endsection

@push('style')
    <style>
        .contact-message {
            background-color: rgba(67, 89, 113, .05);
            white-space: normal;
            word-break: break-word;
            line-height: 1.75;
            min-height: 180px;
        }

        .contact-avatar-lg {
            width: 52px;
            height: 52px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            font-weight: 600;
            flex-shrink: 0;
        }
    </style>
@endpush
