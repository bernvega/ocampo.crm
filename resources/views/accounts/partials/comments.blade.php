            @inject('CommentsColor', 'App\Services\BladeServices\CommentsColorService')
            <div class="table-container">
                <table class="table">
                    <thead>
                        <th class="text-left">#</th>
                        <th class="text-left">Fecha Gestión</th>
                        <th class="text-left">Gestión</th>
                        <th class="text-left">Iniciales</th>
                        <th class="text-left">Gestor</th>
                        <th class="text-left">Código de Acción</th>
                        <th class="text-left">Código de Resultado</th>
                        <th class="text-left">Origen</th>
                    </thead>
                    <tbody id="resultsBody">
                        @foreach ($comments as $comment)
                            @if($comment->RESALTAR == 1 && !is_null($comment->COLOR))
                            <tr style="background-color:{{$CommentsColor::GetCommentBGColor($comment->COLOR)}}; color:$CommentsColor::GetCommentForeColor($comment->COLOR)}}">
                            @else
                            <tr>
                            @endif
                                <td>{{ $comment->NUMERO }}</td>
                                <td class="donot-break-word">{{Carbon\Carbon::parse($comment->FECHAGESTION)->format('d/m/Y H:i:s')}}</td>
                                <td>{{ $comment->GESTION }}</td>
                                <td>{{ $comment->INICIALES }}</td>
                                <td>{{ $comment->ASESOR }}</td>
                                <td>{{ $comment->CA }}</td>
                                <td>{{ $comment->CR }}</td>
                                <td>{{ $comment->ORIGEN }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>