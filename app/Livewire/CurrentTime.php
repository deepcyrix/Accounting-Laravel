<?php

namespace App\Livewire;

use Livewire\Component;
use Carbon\Carbon;

class CurrentTime extends Component
{

    public $timezone = 'Asia/Manila';

    public function mount($timezone = "Asia/Manila")
    {
        $this->timezone = $timezone;
    }

    public function render()
    {
        $timezone = $this->timezone;
        return view('livewire.current-time', [
            'time' => Carbon::now("$timezone")->format('h:i:s A'),
        ]);
    }
}
