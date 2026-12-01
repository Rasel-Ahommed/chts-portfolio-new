@props([
    'name' => 'date',
    'label' => 'Date Range',
    'col' => 'col-md-3',
])

<div class="{{ $col }}">
    <label class="form-label">{{ __($label) }}</label>
    <input name="{{ $name }}" type="text" class="form-control date-range" placeholder="@lang('Start Date - End Date')" autocomplete="off" value="{{ request($name) }}">
</div>
