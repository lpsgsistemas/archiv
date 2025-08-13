<div class="row">
    <div class="col-12 text-center my-5" wire:loading>
        <i class="fa-solid fa-spinner fa-spin fa-2xl mb-3"></i>
        <p>Carregando</p>
    </div>

    <div class="col" wire:loading.remove>
        <div class="row">
            <div class="form-group col-12 mt-4" wire:ignore>
                <div class="form-group-file">
                    <div class="text"><span>{{ $label }}</span></div>
                    <label class="file" for="files">Anexar imagens</label>
                    <input type="file" wire:model="files" id="files" style="opacity:0; z-index:-1;"
                        class="position-absolute" accept="image/*" multiple>
                </div>
                @error('files')
                    <span class="error">{{ $message }}</span>
                @enderror

                @error('files.*')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            @if (count($result) >= 1 || count($files) >= 1)
                <div class="col-md-3 mb-3 d-flex flex-column">
                    <label for=""></label>
                    <button class="btn btn-danger" wire:click.prevent onclick="confirmDestroyAll()"><i
                            class="fas fa-trash"></i>
                        Remover tudo</button>
                </div>
            @endif

        </div>
    </div>

    <div class="col-12" wire:loading.remove>
        <div class="row" wire:sortable="updateOrderImages" style="overflow: hidden">
            @foreach ($files as $item)
                <div class="col-3 mb-3 p-3 position-relative" wire:sortable.item="{{ $loop->index }}"
                    wire:key="gallery-temp-{{ $loop->index }}">
                    <img wire:sortable.handle src="{{ asset_gallery($item, '', 'public') }}" class="img-fluid"
                        alt="" style="height: 200px; object-fit:cover">
                </div>
            @endforeach
        </div>
    </div>

    @if (count($files) > 0)
        <div class="col-12 mb-4">
            <hr>
        </div>
    @endif

    <div class="col-12 position-relative" wire:loading.remove>
        <div class="row position-relative" wire:sortable="updateOrderImagesResult" style="overflow: hidden">
            @foreach ($result as $item)
                <div class="col-3 mb-3 p-3 position-relative" wire:sortable.item="{{ $item->id }}"
                    wire:key="{{ $item->id }}">
                    @if ($loop->index == 0)
                        <div class="image-first">Imagem Principal</div>
                    @endif
                    <button wire:click.prevent class="border-0 rmImgBtn d-block text-danger"
                        style="right: 0px; top: 0px;" onclick="confirmDestroy({{ $item->id }})"><i
                            class="fa-regular fa-circle-xmark"></i>
                    </button>
                    <img wire:sortable.handle src="{{ $item->getUrl('thumb') }}" class="img-fluid" alt=""
                        style="height: 200px; object-fit:cover;">
                </div>
            @endforeach
        </div>
    </div>
</div>

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            window.confirmDestroy = function(id) {
                Swal.fire({
                    title: 'Você tem certeza?',
                    text: "Você não poderá reverter isso!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Sim, delete!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Livewire.emit('Gallery::addExeptsId', id);
                    }
                });
            };

            window.confirmDestroyAll = function() {
                Swal.fire({
                    title: 'Você tem certeza?',
                    text: "Você não poderá reverter isso!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Sim, remover tudo!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Livewire.emit('Gallery::addExeptsAllIds', @json($result->pluck('id')->toArray()));
                    }
                });
            }
        });
    </script>
@endpush

@push('css')
    <link rel="stylesheet" href="{{ asset('vendor/admin-setup/css/admin/components.css') }}">
    <style>
        .image-first {
            position: absolute;
            background: white;
            border-radius: 5px;
            padding: 5px 10px;
            font-size: .8rem;
            top: 25px;
            left: 25px;
        }
    </style>
@endpush
