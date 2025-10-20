<?php

namespace App\Livewire\App\Inmates;

use App\Concerns\AccessControl;
use App\InmateCategory as InmateCategoryEnum;
use App\Models\Inmate;
use App\Models\InmateCategory;
use App\Models\InmateStatus;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use WireUi\Traits\WireUiActions;

class Edit extends Component
{
    use AccessControl, WireUiActions;

    public ?Inmate $inmate = null;

    public bool $showModal = false;

    // Inmate fields
    public ?string $inmate_status_id = null;

    public ?string $inmate_category_id = null;

    public ?string $released_at = null;

    public ?string $remark = null;

    public ?string $term = null;

    public array $convictionTerms = [
        'Long Term',
        'Short Term',
        'IDR (Death Row)',
        'Lifers',
    ];

    public ?string $custom_status = null;

    public ?int $othersStatusId = null;

    protected function rules(): array
    {
        $allowedCategoryIds = $this->allowedCategoryIds();

        $rules = [
            'inmate_status_id' => 'required|exists:inmate_statuses,id',
            'inmate_category_id' => [
                'required',
                Rule::exists('inmate_categories', 'id'),
                Rule::in($allowedCategoryIds),
            ],
            'released_at' => 'nullable|date|after_or_equal:admitted_at',
            'remark' => 'nullable|string|max:1000',
            'term' => ['nullable', 'string'],
            'custom_status' => ['nullable', 'string', 'max:255'],
        ];

        if ((int) $this->inmate_category_id === InmateCategoryEnum::CONVICTED->value) {
            $rules['term'] = ['required', Rule::in($this->convictionTerms)];
        }

        if ($this->isOtherStatusSelected()) {
            $rules['custom_status'] = ['required', 'string', 'max:255'];
        }

        return $rules;
    }

    public function mount(): void
    {
        $this->authorize('create inmate');
        $this->othersStatusId = InmateStatus::where('name', 'Others')->value('id');
    }

    #[On('edit-inmate')]
    public function handleEditInmate($inmateId): void
    {
        $this->editInmate((int) $inmateId);
    }

    public function editInmate(int $inmateId): void
    {
        try {
            $this->inmate = $this->getInmatesQuery()
                ->with(['status', 'category'])
                ->findOrFail($inmateId);

            // Load inmate data
            $this->inmate_status_id = $this->inmate->inmate_status_id ? (string) $this->inmate->inmate_status_id : null;
            $this->inmate_category_id = $this->inmate->inmate_category_id ? (string) $this->inmate->inmate_category_id : null;
            $this->released_at = $this->inmate->released_at?->format('Y-m-d');
            $this->remark = $this->inmate->remark;
            $this->term = $this->inmate->term;
            $this->custom_status = null;

            $this->showModal = true;
            $this->resetValidation();
        } catch (\Exception $e) {
            $this->notification()->error('Error', 'Failed to load inmate data.');
        }
    }

    public function save(): void
    {
        $this->authorize('create inmate');

        $this->validate();

        if ((int) $this->inmate_category_id !== InmateCategoryEnum::CONVICTED->value) {
            $this->term = null;
        }

        if (! $this->isOtherStatusSelected()) {
            $this->custom_status = null;
        }

        // Additional validation: only allow setting release date if it's currently null
        if ($this->inmate->released_at && $this->released_at !== $this->inmate->released_at?->format('Y-m-d')) {
            $this->addError('released_at', 'Release date can only be set if the inmate has not been released yet.');

            return;
        }

        $statusId = $this->inmate_status_id;

        if ($this->isOtherStatusSelected()) {
            $customStatus = Str::of($this->custom_status)->trim()->value();
            $status = InmateStatus::firstOrCreate(['name' => $customStatus]);
            $statusId = (string) $status->id;
            $this->inmate_status_id = $statusId;
        }

        try {
            $this->inmate->update([
                'inmate_status_id' => $statusId,
                'inmate_category_id' => $this->inmate_category_id,
                'released_at' => $this->released_at,
                'remark' => $this->remark,
                'term' => $this->term,
            ]);

            $this->notification()->success('Success', 'Inmate updated successfully!');
            $this->dispatch('inmate-updated');
            $this->closeModal();
        } catch (\Exception $e) {
            $this->notification()->error('Error', 'Failed to update inmate.');
        }
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->reset(['inmate', 'inmate_status_id', 'inmate_category_id', 'released_at', 'remark', 'term', 'custom_status']);
        $this->resetValidation();
    }

    #[Computed()]
    public function statuses()
    {
        return InmateStatus::orderBy('name')->get();
    }

    #[Computed()]
    public function categories()
    {
        $query = InmateCategory::orderBy('id');

        if ($this->inmate) {
            $query->where('id', '>=', $this->inmate->inmate_category_id);
        }

        return $query->get();
    }

    protected function allowedCategoryIds(): array
    {
        if (! $this->inmate) {
            return InmateCategory::pluck('id')->map(fn ($id) => (string) $id)->toArray();
        }

        return InmateCategory::where('id', '>=', $this->inmate->inmate_category_id)
            ->pluck('id')
            ->map(fn ($id) => (string) $id)
            ->toArray();
    }

    protected function isOtherStatusSelected(): bool
    {
        return $this->othersStatusId !== null && (int) $this->inmate_status_id === $this->othersStatusId;
    }

    public function render()
    {
        return view('livewire.app.inmates.edit');
    }
}
