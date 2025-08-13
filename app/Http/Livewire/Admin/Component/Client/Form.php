<?php
/*
*            (__)
*            (oo)
*     /-------\/
*    / |     ||
*   *  ||----||
*      ^^    ^^
*     Vaca Esperta
*/
namespace App\Http\Livewire\Admin\Component\Client;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Client;

class Form extends Component
{
    use WithPagination;

    public $form, $result;

    protected $rules = [
        // 'form.title' => 'required|string|min:2|max:60',
    ];

    protected $messages = [
        // 'form.title.required' => 'O campo título é obrigatório.',
    ];

    public function mount($id = null)
    {
        $this->form = [];

        $this->result = $id ? Client::find($id) : new Client;

        if (!is_null($this->result)) {
            $this->form = $this->result->toArray();
        }
    }

    public function submit()
    {
        $this->validate();
        $result = Client::find($this->form['id']);

        if ($result->exists) {
            $result->fill($this->form)->save();
        }

        session()->flash('success', 'Cadastro realizado sucesso!');

        return redirect()->intended(route('admin_setup.dashboard.index'));
    }

    public function render()
    {
        return view('livewire.admin.component.client.form')->layout('admin-setup::livewire.layouts.app');
    }
}
