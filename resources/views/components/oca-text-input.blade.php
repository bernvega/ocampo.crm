@props(['type' => 'text', 'name' => '', 'icon' => '', 'value' => null, 'label' => ''])

<div class="field-row">
    @if(!$icon=='')
        <i data-lucide="{{$icon}}"></i>
    @endif
    <input
        id="{{$name}}"
        name="{{$name}}"
        class="block w-full @error($name) is-invalid @enderror"
        name="{{$name}}"
        value="{{ old($name, $value) }}"
        autocomplete="{{$name}}"
        placeholder="{{$label}}"
        {{
            $attributes->merge([
                'type' => "text",
                'autofocus' => false
                ])
        }}
    >
    <x-input-error class="mt-2" :messages="$errors->get('phone')" />
</div>
