                            <div class="bottom-separator pb-xs">
                                <strong>#{{ $employee->user->id }}</strong>
                            </div>

                            <div>
                                {{ $employee->user->username }}
                            </div>

                            <div>
                                {{ $employee->user->name }}
                            </div>

                            <div>
                                @if($employee->user->authorized)
                                    <div class="badge badge-success">
                                        Autorizado
                                    </div>
                                @else
                                    <div class="badge badge-danger">
                                        No Autorizado
                                    </div>
                                    
                                @endif
                            </div>
