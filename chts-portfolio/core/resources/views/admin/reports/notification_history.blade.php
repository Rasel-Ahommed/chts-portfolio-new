@extends('admin.layouts.app')
@section('content')
    <div class="row mb-3">
        <div class="col-12 d-flex justify-content-end">
            @if(isset($user) && $user)
                <a href="{{ route('admin.users.notification.single',$user->id) }}" class="btn btn-outline-primary btn-sm"><i class="bx bx-paper-plane"></i> @lang('Send Notification')</a>
            @else
                <form class="d-flex gap-2" method="GET">
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="@lang('Search User')" value="{{ request('search') }}">
                    <button type="submit" class="btn btn-primary btn-sm"><i class="bx bx-search"></i></button>
                </form>
            @endif
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="table-responsive text-nowrap">
                    <table class="table">
                        <thead>
                        <tr>
                            <th>@lang('User')</th>
                            <th>@lang('Sent')</th>
                            <th>@lang('Sender')</th>
                            <th>@lang('Subject')</th>
                            <th>@lang('Action')</th>
                        </tr>
                        </thead>
                        <tbody>
                            @forelse($logs as $log)
                                <tr>
                                    <td>
                                        @if($log->user)
                                            <span class="fw-medium">{{ $log->user->fullname }}</span>
                                            <br>
                                            <small class="text-muted">{{ $log->user->username }}</small>
                                        @else
                                            <span class="fw-medium">@lang('System')</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ showDateTime($log->created_at) }}
                                        <br>
                                        <small class="text-muted">{{ diffForHumans($log->created_at) }}</small>
                                    </td>
                                    <td>
                                        <span class="fw-medium">{{ keyToTitle($log->notification_type) }}</span> <br> <small class="text-muted">@lang('via') {{ __($log->sender) }}</small>
                                    </td>
                                    <td>@if($log->subject) {{ __($log->subject) }} @else <span class="text-muted">@lang('N/A')</span> @endif</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary notifyDetail" data-type="{{ $log->notification_type }}" @if($log->notification_type == 'email') data-message="{{ route('admin.report.email.details',$log->id)}}" @else data-message="{{ $log->message }}" @if($log->image) data-image="{{asset(getFilePath('push').'/'.$log->image)}}" @endif @endif data-sent_to="{{ $log->sent_to }}"><i class="bx bx-desktop"></i> @lang('Detail')</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <img src="{{ asset('assets/images/empty_list.png') }}" alt="@lang('No data')" class="mb-3" style="max-width: 180px;">
                                        <p class="mb-0 text-muted">@lang('No notification found.')</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table><!-- table end -->
                </div>
                @if($logs->hasPages())
                <div class="card-footer">
                    {{ paginateLinks($logs) }}
                </div>
                @endif
            </div><!-- card end -->
        </div>
    </div>


<div class="modal fade" id="notifyDetailModal" tabindex="-1" aria-labelledby="notifyDetailModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="notifyDetailModalLabel">@lang('Notification Details')</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <h5 class="text-center mb-3">@lang('To'): <span class="sent_to"></span></h5>
        <div class="detail"></div>
      </div>
    </div>
  </div>
</div>
@endsection


@push('script')
<script>
    $('.notifyDetail').on('click',function(){
        var message = ''
        if($(this).data('image')){
            message += `<img src="${$(this).data('image')}" class="w-100 mb-2" alt="image">`;
        }
        message += $(this).data('message');
        var sent_to = $(this).data('sent_to');
        var modal = $('#notifyDetailModal');
        if($(this).data('type') == 'email'){
            var message = `<iframe src="${message}" height="500" width="100%" title="Iframe Example"></iframe>`
        }
        $('.detail').html(message)
        $('.sent_to').text(sent_to)
        modal.modal('show');
    });
</script>
@endpush
