<?php

namespace App\Livewire\App\NonCustodialReports\PreSentenceSupervisionIntakeForm;

use App\Concerns\AccessControl;
use App\Models\NonCustodialReports\PreSentenceSupervisionIntakeForm;
use Livewire\Component;

class Detail extends Component
{
    use AccessControl;

    public $report;

    public function mount(int $id)
    {
        $this->authorize('view non custodial reports');
        $this->report = $this->getPreSentenceSupervisionIntakeFormQuery()
            ->findOrFail($id);
    }

    public function render()
    {
        return view('livewire.app.non-custodial-reports.pre-sentence-supervision-intake-form.detail');
    }
}
