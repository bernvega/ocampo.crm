<option value="">Seleccione...</option>
@foreach($resultcodes as $resultcodes)
    <option value="{{$resultcodes->CR}}">{{$resultcodes->DESCRIBE}}</option>
@endforeach