<?php

namespace App\Livewire\Components;

use Livewire\Component;

class TiptapEditor extends Component
{
    public $content = '';

    public $name = 'content';

    public $placeholder = 'Start writing...';

    public function mount($content = '', $name = 'content', $placeholder = 'Start writing...')
    {
        $this->content = $content;
        $this->name = $name;
        $this->placeholder = $placeholder;
    }

    public function render()
    {
        return view('livewire.components.tiptap-editor');
    }
}
