@component($typeForm, get_defined_vars())
<div
    data-controller="editor"
    data-editor-content-value='{{is_array($value) ? json_encode($value): $value ?? '{}'}}'
    data-editor-tools-value='@json($tools)'
    data-editor-field-value="{{ $id }}"
    data-editor-input-value="{{ $id }}_input"
>
    <div id="{{ $id }}" class="content-margin"></div>
    <input type="hidden" id="{{ $id }}_input" name="{{$name}}" value='{{is_array($value) ? json_encode($value): $value ?? '{}'}}'>
</div>
@endcomponent
