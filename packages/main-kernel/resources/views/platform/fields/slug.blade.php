@component($typeForm, get_defined_vars())
    @php
        $slugFieldId = $id . uniqid();
    @endphp

    <div data-controller="slug"
         data-slug-watch-value="{{ $watch ? 'true' : 'false' }}"
         data-slug-target-id-value="{{ $target }}"
         data-slug-slug-id-value="{{ $slugFieldId }}"
    >
        <div class="form-check mb-2">
            <input class="form-check-input" type="checkbox" value="1" id="{{ $slugFieldId }}-auto" {{ $watch ? 'checked' : '' }}>
            <label class="form-check-label" for="{{ $slugFieldId }}-auto">
                Генерировать автоматически
            </label>
        </div>

        <div class="input-group">
            <input
                type="text"
                name="{{ $name }}"
                id="{{ $slugFieldId }}"
                class="form-control"
                value="{{ old($name, $value) }}"
            />
            <button class="btn btn-outline-secondary" type="button" data-action="slug#manualUpdate">
                Обновить вручную
            </button>
        </div>
    </div>
@endcomponent
