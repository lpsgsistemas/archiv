<?php

namespace App\Http\Livewire\Admin\Component\Appointment;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Appointment;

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

        $this->result = $id ? Appointment::find($id) : new Appointment;

        if (!is_null($this->result)) {
            $this->form = $this->result->toArray();
        }
    }

    public function submit()
    {
        $this->validate();
        $result = Appointment::find($this->form['id']);

        if ($result->exists) {
            $result->fill($this->form)->save();
        }

        session()->flash('success', 'Cadastro realizado sucesso!');

        return redirect()->intended(route('admin_setup.dashboard.index'));
    }

    public function render()
    {
        return view('livewire.admin.component.appointment.form')->layout('admin-setup::livewire.layouts.app');
    }
}
