<div>
    {{-- @permission('admin.appointments.create')
        <div class="row">
            <div class="col">
                <a href="{{ route('admin.appointments.create') }}" class="btn btn-success"><i class="fa fa-plus"></i> Novo</a>
            </div>
        </div>
    @endpermission --}}

    <div class="row mt-4">
        <div class="col-12 mb-3">
            <label for="">Buscar por e-mail</label>
            <input type="search" placeholder="Buscar por e-mail" class="form-control"
                wire:model.lazy="filter.and.like.email">
        </div>

        <div class="col-12 col-md-6 mb-3">
            <label for="">Buscar por telefone</label>
            <input type="search" placeholder="(00) 0 0000-0000" class="form-control"
                wire:model.lazy="filter.and.like.phone" data-mask="(00) 0 0000-0000">
        </div>

        <div class="col-12 col-md-6 mb-3">
            <label for="verified_token">Número verificado</label>
            <select id="verified_token" class="form-control" wire:model="filter.and.equals.verified_token" name="verified_token">
                <option value="all">Todos</option>
                <option value="0">Não verificados</option>
                <option value="1">Verificados</option>
            </select>
        </div>

        <div class="col-12 col-md-6 mb-3">
            <label for="">Área de atuação</label>
            <select id="role" class="form-control" wire:model="filter.and.equals.role" name="role">
                <option value="all">Todos</option>
                <option value="Gestão de Projetos">Gestão de Projetos</option>
                <option value="Recursos Humanos">Recursos Humanos</option>
                <option value="Marketing">Marketing</option>
                <option value="Vendas">Vendas</option>
                <option value="Logística">Logística</option>
                <option value="Educação">Educação</option>
                <option value="Finanças">Finanças</option>
                <option value="Outro">Outro</option>
            </select>
        </div>

        <div class="col-12 col-md-6 mb-3">
            <label for="type">Interesse em</label>
            <select id="type" class="form-control" wire:model.lazy="typeFilter" name="type">
                <option value="all">Todos</option>
                <option value="Help Es">Help Es</option>
                <option value="Treinamento">Treinamentos</option>
            </select>
        </div>

        <div class="col-12 col-md-6 mb-3">
            <label for="status">Status</label>
            <select id="status" class="form-control" wire:model="filter.and.equals.status" name="status">
                <option value="1">Ativos</option>
                <option value="0">Arquivados</option>
            </select>
        </div>

        <div class="col-12 col-md-6 mb-3">
            <label for="datetime">Criado em</label>
            <input id="datetime" type="text" wire:ignore class="form-control dateflat" placeholder="Criado em" autocomplete="off">
        </div>

        <div class="col-12 my-4">
            <button wire:click.prevent="filterReset" class="btn btn-sm btn-info">Limpar Filtros</button>
        </div>
    </div>


    <div>
        <div class="row d-flex justify-content-center py-4">
            <div class="col-12 table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="min-width: 8rem;">Nome</th>
                            <th>E-mail</th>
                            <th style="min-width: 8rem;">Telefone</th>
                            <th>Contato de preferência</th>
                            <th>Interesse</th>
                            <th>Agendamentos realizados</th>
                            <th>Criado em</th>
                            <th class="text-right">Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($result as $item)
                            <tr  class="{{ $item->status == true ? '' : 'disabled' }}">
                                <td>
                                    {{ $item->name }} <br>

                                    <small>{{ $item->role ?? '' }}</small>

                                    @if ($item->status == false)
                                    <br><span class="badge badge-secondary text-white">Arquivado</span>
                                    @endif
                                </td>
                                <td>
                                    <p class="mb-0">{{ $item->email }}</p>
                                </td>
                                <td>
                                    {{ $item->phone }} <br>
                                    @if ($item->verified_at)
                                    <small><i>Verificado em: {{ getDateTimeHumanized( \Carbon\Carbon::create($item->verified_at))  }} </i></small>
                                    @endif
                                </td>
                                <td>
                                    {{ $item->contact_via }}
                                </td>
                                <td>
                                    @if (!is_null($item->role))
                                    Treinamento
                                    @else
                                    Help<i>ES</i>
                                    @endif
                                </td>
                                <td>
                                    <p class="mb-2">
                                        Help<i>ES</i>:
                                        <strong>{{ count($item->appointments->where('type', 'Help Es')) }}</strong>
                                    </p>
                                    <p class="mb-0">
                                        Treinamento:
                                        <strong>{{ count($item->appointments->where('type', 'Treinamento')) }}</strong>
                                    </p>
                                </td>
                                <td>
                                    {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/y H:i') }}
                                </td>
                                <td class="text-right">
                                    <div class="dropdown">
                                        <button class="btn btn-custom  dropdown-toggle" type="button" id="dropdownMenuButton{{ $item->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fas fa-bars"></i>
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-left"
                                            aria-labelledby="dropdownMenuButton{{ $item->id }}">

                                            @if ($item->status == true)
                                                @permission('admin.clients.edit')
                                                    <a class="dropdown-item" wire:click.defer="confirmDisable({{ $item->id }})" data-toggle="tooltip" data-placement="top">
                                                        <i class="fas fa-archive"></i> Arquivar
                                                    </a>
                                                @endpermission
                                            @endif

                                            @permission('admin.clients.destroy')
                                                <a class="dropdown-item" wire:click.defer="confirmDestroy({{ $item->id }})" data-toggle="tooltip" data-placement="top" title="" data-original-title="@lang('actions.destroy')">
                                                    <i class="fa-regular fa-trash-can"></i> Descartar
                                                </a>
                                            @endpermission
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $result->links() }}
            </div>
        </div>
    </div>
</div>

@push('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.6.13/flatpickr.min.css"
        integrity="sha512-MQXduO8IQnJVq1qmySpN87QQkiR1bZHtorbJBD0tzy7/0U9+YIC93QWHeGTEoojMVHWWNkoCp8V6OzVSYrX0oQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

        <style>
            span.flatpickr-day.today{
                color: white !important;
                background-color: #292343e1;
                border-color: #423d59 !important;
            }
            span.flatpickr-day.prevMonthDay,span.flatpickr-day.nextMonthDay{
                opacity: 0.3;
            }

            .dropdown-item:hover{
                cursor: pointer;
            }

            tr.disabled{
                background-color: whitesmoke;
            }
        </style>
@endpush

@push('js')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.6.13/l10n/pt.min.js"
    integrity="sha512-bf3wMf+N6l2c9+iuGQRhed0jz7NvuWDBnfoibBG3+JuFbsH9tHzg2KEb/bLvi73uLtRNhHa2PIb4B8Odj2P+8A=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>

        function createPickr() {
            flatpickr('.dateflat', {
                locale: "pt",
                allowInput: true,
                enableTime: false,
                dateFormat: "d/m/Y",
                disableMobile: false,
                mode: "range",
                onChange: function(selectedDates, dateStr, instance) {
                    if (selectedDates.length == 2) {
                        @this.set('filter.and.between.created_at', selectedDates);
                    }
                }
            });
        }

        document.addEventListener('calendar', createPickr())

        document.addEventListener('DOMContentLoaded', createPickr())

        document.addEventListener('filterReset', envent => {
            flatpickr('.dateflat').clear();
            createPickr();
        })

    </script>
@endpush
