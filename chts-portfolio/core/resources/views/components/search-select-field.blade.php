@props([
    'name',
    'label' => null,
    'options' => [],
    'placeholder' => 'All',
    'col' => 'col-md-3',
])

<div class="{{ $col }}">
    <label class="form-label">{{ __($label ?? keyToTitle($name)) }}</label>
    <select name="{{ $name }}" class="form-select search-select-field">
        <option value="">{{ __($placeholder) }}</option>
        @foreach ($options as $option)
            <option value="{{ $option }}" @selected(request($name) == $option)>{{ $option }}</option>
        @endforeach
    </select>
</div>
