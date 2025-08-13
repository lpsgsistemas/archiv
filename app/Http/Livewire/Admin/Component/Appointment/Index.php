<?php

namespace App\Http\Livewire\Admin\Component\Appointment;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Appointment;
use Cow\AdminSetup\Traits\WithFilters;

class Index extends Component
{
    public $searchClient, $paymentStatus, $order;

    use WithPagination;
    use WithFilters;

    protected $paginationTheme = 'bootstrap';

    public function mount(){
        $this->paymentStatus = config('pagarme');
        $this->order = 'created_at';
    }
    public function render()
    {
        $result = Appointment::filters($this->filter)
        ->when($this->searchClient, function($query){
            $query->whereHas('client', function ($q){
                $q->where('name', 'like', '%' .$this->searchClient .'%')
                ->orWhere('phone', 'like', '%' .$this->searchClient .'%');
            });
        })
        ->orderBy($this->order, 'DESC')
        ->paginate();

        return view('livewire.admin.component.appointment.index', compact('result'))->layout('admin-setup::livewire.layouts.app');
    }
}
