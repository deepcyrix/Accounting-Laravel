<?php

namespace App\Livewire\Core;

use Livewire\Component;

class ReplaceButtonModal extends Component
{
    public $type;

    public $uuid;
    public $url;
    public $modelFolder;
    public $modelClass;
    public $modelCode;


    public function mount($type, $uuid, $url, $modelFolder, $modelClass, $modelCode)
    {
        $this->type = $type;
        $this->uuid = $uuid;
        $this->url = $url;
        $this->modelFolder = $modelFolder;
        $this->modelClass = $modelClass;
        $this->modelCode = $modelCode;
    }


    public function render()
    {
        return view('livewire.core.replace-button-modal');
    }
}
