<?php

namespace App\Http\Livewire\Admin\Component\Client;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Client;
use Cow\AdminSetup\Traits\WithFilters;

class Index extends Component
{
    use WithPagination, WithFilters;

    public $typeFilter;

    protected $listeners = ['destroy', 'disable'], $paginationTheme = 'bootstrap';

    public function mount()
    {
        $this->filter['and']['equals']['status'] = 1;
    }

    public function render()
    {
        $result = Client::filters($this->filter)
        ->orderBy('created_at', 'DESC')
        ->when($this->typeFilter, function($query){
            if($this->typeFilter == 'Help Es'){
                $query->whereNull('role');
            }
            else{
                $query->whereNotNull('role');
            }
        })
        ->paginate(12);

        return view('livewire.admin.component.client.index', compact('result'))->layout('admin-setup::livewire.layouts.app');
    }

    public function confirmDestroy($id)
    {
        $this->dispatchBrowserEvent('swal:confirm', [
            'type' => 'warning',
            'title' => 'Tem certeza que deseja excluir?',
            'text' => '',
            'method' => 'destroy',
            'id' => $id,
        ]);
    }

    public function confirmDisable($id)
    {
        $this->dispatchBrowserEvent('swal:confirm', [
            'type' => 'warning',
            'title' => 'Tem certeza que deseja arquivar cliente?',
            'text' => '',
            'method' => 'disable',
            'id' => $id,
        ]);
    }

    public function destroy($id)
    {
        Client::findOrFail($id)->delete();

        session()->flash('success', 'Cadastro excluído com sucesso!');

        return redirect()->intended(route('admin.clients.index'));
    }

    public function disable($id)
    {
        Client::findOrFail($id)->update(['status' => 0]);

        session()->flash('success', 'Cliente arquivado com sucesso!');

        return redirect()->intended(route('admin.clients.index'));
    }

    public function filterReset()
    {
        $this->filter = [];
        $this->filter['and']['equals']['status'] = 1;
        $this->typeFilter = null;
        $this->dispatchBrowserEvent('filterReset');
    }
}
