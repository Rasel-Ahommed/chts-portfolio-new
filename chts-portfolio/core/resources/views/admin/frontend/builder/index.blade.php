@extends('admin.layouts.app')
@section('content')
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.frontend.manage.pages') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bx bx-arrow-back"></i> @lang('Back')
        </a>
    </div>

    @if ($pData->is_default == Status::NO)
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('admin.frontend.manage.pages.update') }}" method="POST">
                            @csrf
                            <input name="id" type="hidden" value="{{ $pData->id }}">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between">
                                            <label class="form-label">@lang('Page Name')</label>
                                            <a href="javascript:void(0)" class="buildSlug"><small><i class="bx bx-link"></i> @lang('Make Slug')</small></a>
                                        </div>
                                        <input class="form-control" name="name" type="text" value="{{ $pData->name }}" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between">
                                            <label class="form-label">@lang('Page Slug')</label>
                                            <span class="slug-verification"></span>
                                        </div>
                                        <input class="form-control" name="slug" type="text" value="{{ $pData->slug }}" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label d-block">&nbsp;</label>
                                        <button class="btn btn-primary w-100" type="submit">@lang('Submit')</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="row g-3">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">{{ __($pData->name) }} @lang('Page')</h5>
                </div>

                <div class="card-body">
                    <div class="submitRequired alert alert-warning d-none">
                        <i class="bx bx-error-circle"></i> @lang("You've to click on the Update Now button to apply the changes")
                    </div>
                    <form action="{{ route('admin.frontend.manage.section.update', $pData->id) }}" method="post">
                        @csrf
                        <ol id="page_sections" class="simple_with_drop vertical sec-item">
                            @if ($pData->secs != null)
                                @foreach (json_decode($pData->secs) as $sec)
                                    <li class="sortable-item highlight icon-move item">
                                        <i class="bx bx-move sortable-icon"></i>
                                        <span class="d-inline-block me-auto"> {{ isset($sections[$sec]['name']) ? __($sections[$sec]['name']) : '' }}</span>
                                        <i class="ms-auto d-inline-block remove-icon remove-icon-color bx bx-trash"></i>
                                        <input name="secs[]" type="hidden" value="{{ $sec }}">
                                    </li>
                                @endforeach
                            @else
                                <li class="empty-state">
                                    <span>@lang('Drag & drop your section here')</span>
                                </li>
                            @endif
                        </ol>
                        <button class="btn btn-primary w-100" type="submit">@lang('Update Now')</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">@lang('Sections')</h5>
                    <small class="text-primary">@lang('Drag the section to the left side you want to show on the page.')</small>
                </div>

                <div class="card-body">
                    <ol id="sections_items" class="simple_with_no_drop vertical">
                        @foreach ($sections as $k => $secs)
                            @continue($secs['no_selection'] ?? false)
                            <li class="highlight icon-move clearfix" data-key="{{ $k }}">
                                <i class="bx bx-grid-alt sortable-icon"></i>
                                <span class="d-inline-block me-auto"> {{ __($secs['name']) }}</span>
                                <i class="ms-auto d-inline-block remove-icon remove-icon-color bx bx-trash"></i>
                                <div class="float-end d-inline-block manage-content">
                                    <a class="btn cog-btn text-center" href="{{ route('admin.frontend.sections', $k) }}" target="_blank">
                                        <i class="bx bx-cog m-0 p-0"></i>
                                    </a>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
    <style>
        .simple_with_drop,
        .simple_with_no_drop {
            user-select: none;
        }

        ol.vertical {
            margin: 0 0 9px 0;
            min-height: 10px;
            padding-left: 0;
            list-style: none;
        }

        ol.vertical li {
            display: flex;
            align-items: center;
            margin: 10px 0;
            padding: 10px;
            color: #474747;
            background: #fdfdfd;
            font-size: 15px;
            font-weight: 600;
            border-radius: .5rem;
            cursor: move;
            position: relative;
            min-height: 55px;
            border: 1px solid rgb(0 0 0 / 6%);
        }

        ol.vertical li i.sortable-icon {
            color: #777777;
            padding-right: 10px;
        }

        ol.vertical li i.remove-icon {
            display: none !important;
        }

        ol.sec-item li i.remove-icon {
            display: block !important;
            cursor: pointer;
        }

        ol.sec-item li .manage-content {
            display: none !important;
        }

        .cog-btn i {
            color: #696cff;
        }

        .empty-state {
            border: 2px dotted #ccc;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem;
            cursor: default;
        }

        #page_sections.dropping {
            border: 2px dotted #ccc;
            padding: 0 1rem;
        }

        .remove-icon-color:hover {
            color: #ea5455 !important;
        }
    </style>
@endpush

@push('script')
    <script src="{{ asset('assets/admin/js/jquery-ui.min.js') }}"></script>
    <script>
        (function($) {
            "use strict";
            var initialSections = getSectionKeys();

            function getSectionKeys() {
                return $(document).find('#page_sections input[name="secs[]"]').map(function() {
                    return $(this).val();
                }).get();
            }

            $("#page_sections").sortable({
                items: "li:not(.empty-state)",
                update: () => handleShowSubmissionAlert()
            });

            $("#sections_items li").draggable({
                stop: function(event, ui) {
                    const element = ui.helper;
                    const key = element.data('key');
                    element.append(`<input type="hidden" name="secs[]" value="${key}">`);

                    if ($('#page_sections').children().length == 0) {
                        watchState(true);
                    }
                    handleShowSubmissionAlert();
                    $('#page_sections').removeClass('dropping');
                },
                start: function(event, ui, offset) {
                    const height = $('.empty-state').outerHeight();

                    if ($('#page_sections').children().length == 1) {
                        $('.empty-state').remove();
                    }

                    $('#page_sections').addClass('dropping').css('min-height', `${height}px`);
                },
                helper: function() {
                    var originalElement = $(this);
                    var clonedElement = originalElement.clone();
                    clonedElement.css('width', '100%');
                    return clonedElement;
                },
                connectToSortable: '#page_sections'
            });

            $("#page_sections").droppable({
                accept: '#sections_items li',
                drop: function(event, ui) {
                    $(this).append(ui.draggable);
                    ui.draggable.removeAttr('style');
                    ui.draggable.removeClass();
                    ui.draggable.addClass('highlight icon-move item ui-sortable-handle').css('height', 'auto');
                }
            });

            $(document).on('click', ".remove-icon", function() {
                $(this).parent('.highlight').remove();
                handleShowSubmissionAlert();
                watchState();
            });

            function watchState(override = false) {
                if ($('#page_sections').children().length == 0 || override) {
                    $('#page_sections').html(`<li class="empty-state">
                        <span>@lang('Drag & drop your section here')</span>
                    </li>`);
                }
            }

            function handleShowSubmissionAlert() {
                const arraysAreEqual = (arr1, arr2) => JSON.stringify(arr1) === JSON.stringify(arr2);

                if (!arraysAreEqual(initialSections, getSectionKeys())) {
                    $('.submitRequired').removeClass('d-none');
                }
            }

            $('.buildSlug').on('click', function() {
                let closestForm = $(this).closest('form');
                let title = closestForm.find('[name=name]').val();
                closestForm.find('[name=slug]').val(title);
                closestForm.find('[name=slug]').trigger('input');
            });

            $('[name=slug]').on('input', function() {
                let closestForm = $(this).closest('form');
                closestForm.find('[type=submit]').addClass('disabled');
                let slug = $(this).val();
                slug = slug.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
                $(this).val(slug);
                var verification = $('.slug-verification');
                if (slug) {
                    verification.html('<small class="text-info"><i class="bx bx-loader-alt bx-spin"></i> @lang('Checking')</small>');
                    $.get("{{ route('admin.frontend.manage.pages.check.slug', $pData->id) }}", {
                        slug: slug
                    }, function(response) {
                        if (!response.exists) {
                            verification.html('<small class="text-success"><i class="bx bx-check"></i> @lang('Available')</small>');
                            closestForm.find('[type=submit]').removeClass('disabled');
                        } else {
                            verification.html('<small class="text-danger"><i class="bx bx-x"></i> @lang('Slug already exists')</small>');
                        }
                    });
                } else {
                    verification.html('');
                }
            });
        })(jQuery);
    </script>
@endpush
