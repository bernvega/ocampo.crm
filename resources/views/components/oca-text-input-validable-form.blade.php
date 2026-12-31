@props(['type' => 'text', 'name' => '', 'icon' => '', 'value' => null, 'label' => '', 'actionlabel' => 'Validar'])

<div class="form-group">
    <label for="{{ $name }}">{{$label}}</label>
    <div class="field-row field-validable">
        @if(!$icon=='')
            <i data-lucide="{{$icon}}"></i>
        @endif
        <input type="text"
            id="{{$name}}"
            name="{{$name}}"
            class="block w-full @error($name) is-invalid @enderror"
            name="{{$name}}"
            value="{{ old($name, $value) }}"
            autocomplete="{{$name}}"
            {{
                $attributes->merge([
                    'type' => "text",
                    'autofocus' => false
                    ])
            }}
        >
        <button type="button" class="btn-validar" id="validateButton">{{$actionlabel}}</button>
    </div>
    <div id="validation-result-{{$name}}" class="field-error"></div>
</div>