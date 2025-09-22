<?php

namespace App\Livewire\App\Complaints\Edit;

use App\Concerns\WithTempUploadedFiles;
use App\Models\Witness as WitnessModel;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;

class Witness extends Component
{
    use WithFileUploads, WithTempUploadedFiles;

    public $witness;

    public string $first_name = '';

    public string $last_name = '';

    public string $email = '';

    public string $phone_number = '';

    public string $state = '';

    public string $nationality = '';

    public string $gender = '';

    public $image;

    public function mount(WitnessModel $witness): void
    {
        $this->witness = $witness;
        $this->first_name = $witness->fname ?? '';
        $this->last_name = $witness->lname ?? '';
        $this->email = $witness->email ?? '';
        $this->phone_number = $witness->phone ?? '';
        $this->state = $witness->state ?? '';
        $this->nationality = $witness->nationality ?? '';
        $this->gender = $witness->gender ?? '';
    }

    public function update(): void
    {
        $this->validate();

        $this->witness->update([
            'fname' => $this->first_name,
            'lname' => $this->last_name,
            'email' => $this->email,
            'phone' => $this->phone_number,
            'state' => $this->state,
            'gender' => $this->gender,
            'nationality' => $this->nationality,
        ]);

        if ($this->image) {
            // Delete existing image if present
            if ($this->witness->image) {
                $this->witness->image->delete();
            }

            $this->witness->image()->create([
                'path' => $this->temporaryUploadedFile($this->image, true),
            ]);
        }

        $this->dispatch('witness_updated', $this->witness->toArray());
        flash()->success('Witness updated successfully');
    }

    public function updatedNationality(): void
    {
        // Reset state when nationality changes to non-Nigerian
        if ($this->nationality !== 'Nigerian') {
            $this->state = '';
        }
    }

    #[Computed()]
    public function states()
    {
        return collect(json_decode(file_get_contents(database_path('seeders/json/states.json')), associative: true))->pluck('state')->toArray();
    }

    public function render()
    {
        return view('livewire.app.complaints.edit.witness');
    }

    protected function rules()
    {
        return [
            'first_name' => ['required', 'string'],
            'last_name' => ['required', 'string'],
            'email' => ['nullable', 'email:rfc'],
            'phone_number' => ['nullable'],
            'state' => [Rule::requiredIf(fn() => $this->nationality === 'Nigerian')],
            'nationality' => ['required'],
            'gender' => ['required'],
            // 'image' => ['nullable', 'mimes:png,jpg,jpeg', 'max:5120'],
        ];
    }
}
