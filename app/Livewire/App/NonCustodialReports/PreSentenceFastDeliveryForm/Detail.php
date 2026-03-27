<?php

namespace App\Livewire\App\NonCustodialReports\PreSentenceFastDeliveryForm;

use App\Concerns\AccessControl;
use Livewire\Component;

class Detail extends Component
{
    use AccessControl;

    public $report;

    public function mount(int $id)
    {
        $this->authorize('view non custodial reports');
        $this->report = $this->getPreSentenceFastDeliveryFormQuery()
            ->findOrFail($id);
    }

    public function render()
    {
        return view('livewire.app.non-custodial-reports.pre-sentence-fast-delivery-form.detail');
    }
}
