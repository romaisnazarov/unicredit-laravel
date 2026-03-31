<div class="mb-3">
    <label for="{{ $id }}">{{ $title }}</label>
    <input type="color"
           id="{{ $id }}"
           name="{{ $name }}"
           value="{{ old($name, $value ?? '#000000') }}"
        {{ $attributes }}
    >
</div>
