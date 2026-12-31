            @foreach ($employees as $employee )
                <tr data-id="{{ $employee->id }}" class="divide-y">
                    <td>{{ $loop->index+1 }}</td>
                    <td class="col-name">{{ $employee->full_name }}</td>
                    <td>{{ $employee->username }}</td>
                    <td>{{Carbon\Carbon::parse($employee->hire_date)->format('d/m/Y')}}</td>
                    <td>{{ $employee->email }}</td>
                    <td class="table-actions flex-items-center">
                        <x-nav-link href="{{ url('employees/'.$employee->id.'/edit') }}" data-id="{{ $employee->id }}" title="Editar">
                            <x-icons.edit-icon></x-icons.edit-icon>
                        </x-nav-link>
                        <x-nav-link href="#" data-id="{{ $employee->id }}" class="btn-delete-field" title="Eliminar" >
                            <x-icons.trash-icon></x-icons.trash-icon>
                        </x-nav-link>

                        <a class="btn btn-xs btn-primary btn-performance-field" href="{{ url('employees/'.$employee->id.'/performance',) }}" data-employee="{{ $employee->id }}" title="Desempeño">
                            <i data-lucide="podium"></i>
                        </a>

                    </td>
                </tr>
            @endforeach
