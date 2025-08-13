<div>
    {{-- @permission('admin.appointments.create')
        <div class="row">
            <div class="col">
                <a href="{{ route('admin.appointments.create') }}" class="btn btn-success"><i class="fa fa-plus"></i> Novo</a>
            </div>
        </div>
    @endpermission --}}

    <div class="row mt-4">
        <div class="col-md-8 mb-3">
            <label for="">Buscar por nome ou telefone de cliente</label>
            <input type="search" placeholder="Ex: João Pedro ou (00) 9 0000-0000" class="form-control"
                wire:model.lazy="searchClient">
        </div>

        <div class="col-md-4 mb-3">
            <label for="">Ordenar por</label>
            <select class="form-control" wire:model="order">
                <option value="created_at">Data de criação do pedido mais recente</option>
                <option value="datetime">Data agendada mais recente</option>
            </select>
        </div>

        <div class="col-md-4">
            <label for="type">Tipo</label>
            <select id="type" class="form-control" wire:model="filter.and.equals.type" name="type">
                <option value="all">Todos</option>
                <option value="Help Es">Help Es</option>
                <option value="Treinamento">Treinamentos</option>
            </select>
        </div>

        <div class="col-md-4" wire:ignore>
            <label for="">Status do Pagamento</label>
            <select class="selectpicker form-control" multiple data-live-search="true"
                data-none-selected-text="Selecione um ou mais status" wire:model="filter.and.in.payment_status">
                <option value="pending">Pendente</option>
                <option value="paid">Pago</option>
                <option value="canceled">Cancelado</option>
                <option value="failed">Com falha</option>
                <option value="active">Ativo (assinatura)</option>
            </select>
        </div>

        <div class="col-md-4">
            <label for="datetime">Data de Agendamento</label>
            <input id="datetime" type="text" wire:ignore class="form-control dateflat"
                placeholder="Data de agendamento" autocomplete="off">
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
                            <th style="vertical-align: middle;">Tipo</th>
                            <th style="vertical-align: middle;">Cliente</th>
                            <th style="vertical-align: middle;">Produto</th>
                            <th style="vertical-align: middle;">Data agendada</th>
                            <th style="vertical-align: middle;">
                                Status do pagamento<br>
                                <small>(pagar.me)</small>
                            </th>
                            <th style="vertical-align: middle;">Criado em</th>
                            <th style="vertical-align: middle;">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($result as $item)
                            <tr>
                                <td>
                                    {{ $item->type }}
                                </td>
                                <td>
                                    {{ $item->client->name ?? '' }} <br>
                                    <small>{{ $item->client->phone ?? '' }}</small>
                                </td>
                                <td>
                                    {{ $item->product }} <br>
                                    <small>R$ {{ $item->product_value }}</small>
                                </td>
                                <td>
                                    @if (!is_null($item->datetime))
                                    {{ \Carbon\Carbon::parse($item->datetime)->format('d/m/y H:i') }}
                                    @endif
                                </td>
                                <td class="d-flex align-items-center">
                                    <span class="circle-status rounded-circle mr-2
                                    {{ $item->payment_status == 'pending' ? 'bg-warning' : '' }}
                                    {{ $item->payment_status == 'paid' ? 'bg-success' : '' }}
                                    {{ $item->payment_status == 'active' ? 'bg-info' : '' }}
                                    {{ $item->payment_status == 'canceled' ? 'bg-danger' : '' }}
                                    {{ $item->payment_status == 'failed' ? 'bg-danger' : '' }}">
                                    </span>
                                    {{ $paymentStatus['status'][$item->payment_status] ?? $item->payment_status }}
                                </td>
                                <td>
                                    {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/y H:i') }}
                                </td>
                                <td class="pt-4">
                                    <a href="{{ route('admin.appointments.details', $item->id) }}" class="btn btn-tool mt-">
                                        Ver detalhes <i class="far fa-sm fa-eye ml-1"></i>
                                    </a>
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
@endpush

@push('js')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"
        integrity="sha512-pHVGpX7F/27yZ0ISY+VVjyULApbDlD0/X0rgGbTqCE7WFW5MezNTWG/dnhtbBuICzsd0WQPgpE4REBLv+UqChw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.6.13/l10n/pt.min.js"
        integrity="sha512-bf3wMf+N6l2c9+iuGQRhed0jz7NvuWDBnfoibBG3+JuFbsH9tHzg2KEb/bLvi73uLtRNhHa2PIb4B8Odj2P+8A=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>


    <script>
        document.addEventListener('calendar', event => {
            flatpickr('.dateflat', {
                locale: "pt",
                allowInput: true,
                enableTime: false,
                dateFormat: "d/m/Y",
                disableMobile: false,
                mode: "range",
                onChange: function(selectedDates, dateStr, instance) {
                    if (selectedDates.length == 2) {
                        @this.set('filter.and.between.datetime', selectedDates);
                    }
                }
            });
        })


        document.addEventListener('DOMContentLoaded', event => {
            flatpickr('.dateflat', {
                locale: "pt",
                allowInput: true,
                enableTime: false,
                dateFormat: "d/m/Y",
                disableMobile: false,
                mode: "range",
                onChange: function(selectedDates, dateStr, instance) {
                    if (selectedDates.length == 2) {
                        @this.set('filter.and.between.datetime', selectedDates);
                    }
                }
            });
        })

        document.addEventListener('filterReset', envent => {
            flatpickr('.dateflat').clear();
            $('.selectpicker').selectpicker('val', []);
        })
    </script>
@endpush
