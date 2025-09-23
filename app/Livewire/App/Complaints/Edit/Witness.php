<?php

namespace App\Livewire\App\Complaints\Edit;

use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Illuminate\Support\Facades\Auth;
use App\Concerns\WithTempUploadedFiles;
use App\Models\Witness as WitnessModel;

class Witness extends Component
{
    use WithFileUploads, WithTempUploadedFiles;

    public $witness;

    public string $first_name = '';

    public string $last_name = '';

    public string $email = '';

    public string $phone_number = '';

    public string $state = '';

    public string $lga = '';

    public string $nationality = '';

    public string $gender = '';

    public $image;

    #[On('show-edit-witness')]
    public function setWitness($id)
    {
        $this->witness = Auth::user()->profile->witnesses()
            ->with(['image'])
            ->findOrFail($id);
        $this->first_name = $this->witness->fname ?? '';
        $this->last_name = $this->witness->lname ?? '';
        $this->email = $this->witness->email ?? '';
        $this->phone_number = $this->witness->phone ?? '';
        $this->state = $this->witness->state ?? '';
        $this->lga = $this->witness->lga ?? '';
        $this->nationality = $this->witness->nationality ?? '';
        $this->gender = $this->witness->gender ?? '';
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
            'lga' => $this->lga,
            'gender' => $this->gender,
            'nationality' => $this->nationality,
        ]);

        if ($this->image) {
            // Delete existing image if present
            if ($this->witness->image) {
                $this->witness->image->update([
                    'path' => $this->temporaryUploadedFile($this->image, true),
                ]);
            } else {
                $this->witness->image()->create([
                    'path' => $this->temporaryUploadedFile($this->image, true),
                ]);
            }
        }

        $this->dispatch('witness_updated', $this->witness->toArray());
        flash()->success('Witness updated successfully');
    }

    public function updatedNationality(): void
    {
        // Reset state and lga when nationality changes to non-Nigerian
        if ($this->nationality !== 'Nigerian') {
            $this->state = '';
            $this->lga = '';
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
            'lga' => [Rule::requiredIf(fn() => $this->nationality === 'Nigerian')],
            'nationality' => ['required'],
            'gender' => ['required'],
            // 'image' => ['nullable', 'mimes:png,jpg,jpeg', 'max:5120'],
        ];
    }
}
