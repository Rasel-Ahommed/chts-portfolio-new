@props([
    'name' => 'search',
    'label' => 'Search',
    'placeholder' => 'Search...',
    'col' => 'col-md-3',
])

<div class="{{ $col }}">
    <label class="form-label">{{ __($label) }}</label>
    <input type="search" name="{{ $name }}" class="form-control" placeholder="{{ __($placeholder) }}" value="{{ request($name) }}">
</div>
