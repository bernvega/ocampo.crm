@props(['type' => 'text', 'name' => '', 'icon' => '', 'value' => null, 'label' => ''])

<div class="form-group">
    <label for="nombreCartera">{{$label}}</label>
    <div class="field-row">
        @if(!$icon=='')
            <i data-lucide="{{$icon}}"></i>
        @endif
        <input type="{{$type}}"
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
    </div>
    @error($name)
        <div class="field-error" id="comments-error" data-error-for="comments">{{ $message }}</div>
    @enderror

</div>