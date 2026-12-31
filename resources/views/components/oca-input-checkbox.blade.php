    <label {{ $attributes->merge([ 'class' => "checkbox"  ])}} >
        <input type="checkbox" id="{{$inputName}}" @if($inputChecked=="yes") checked @endif >
        <span class="checkmark"></span>
        <span class="checkbox-text">{{$inputLabel}}</span>
    </label>
            