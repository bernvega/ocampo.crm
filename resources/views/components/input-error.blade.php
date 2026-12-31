@props(['messages'])

@if($messages)
    <div class="field-error">
        @foreach ((array) $messages as $message)
            {{ $message }}
        @endforeach
    </div>
@endif
