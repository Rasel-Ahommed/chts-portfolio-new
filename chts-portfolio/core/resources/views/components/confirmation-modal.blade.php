<div id="confirmationModal" class="modal fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-top" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Confirmation Alert!')</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST">
                @csrf
                <div class="modal-body">
                    <div class="d-flex align-items-center gap-2">
                        <div class="confirmation-modal-icon flex-shrink-0">
                            <i class="bx bx-error"></i>
                        </div>
                        <p class="question mb-0 pt-1"></p>
                    </div>
                    {{ $slot ?? '' }}
                </div>
                <div class="modal-footer mt-2">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">@lang('No')</button>
                    <button type="submit" class="btn btn-danger confirmation-submit-btn">
                        <span data-submit-label>@lang('Yes')</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('style')
    <style>
        .confirmation-modal-icon {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(234, 84, 85, .12);
            color: #ea5455;
            font-size: 1.3rem;
        }
    </style>
@endpush

@push('script')
    <script>
        (function($) {
            "use strict";

            $(document).on('click', '.confirmationBtn', function() {
                var modal = $('#confirmationModal');
                var data = $(this).data();

                modal.find('.question').text(data.question || '{{ __('Are you sure?') }}');
                modal.find('form').attr('action', data.action);
                modal.find('form').attr('method', data.formMethod || 'POST');

                var submitBtn = modal.find('.confirmation-submit-btn');
                submitBtn.prop('disabled', false);

                modal.modal('show');
            });

            $(document).on('submit', '#confirmationModal form', function() {
                var submitBtn = $(this).find('.confirmation-submit-btn');
                submitBtn.prop('disabled', true);
            });
        })(jQuery);
    </script>
@endpush
