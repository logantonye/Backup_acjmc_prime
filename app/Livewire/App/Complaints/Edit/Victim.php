<?php

namespace App\Livewire\App\Complaints\Edit;

use App\Concerns\WithTempUploadedFiles;
use App\Models\Victim as VictimModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class Victim extends Component
{
    use WithFileUploads, WithTempUploadedFiles;

    public $victim;

    public string $first_name = '';

    public string $last_name = '';

    public string $email = '';

    public string $phone_number = '';

    public string $state = '';

    public string $lga = '';

    public string $nationality = '';

    public string $gender = '';

    public $image;

    #[On('show-edit-victim')]
    public function setVictim($id)
    {
        $this->victim = Auth::user()->profile->victims()
            ->with(['image'])
            ->findOrFail($id);
        $this->first_name = $this->victim->fname ?? '';
        $this->last_name = $this->victim->lname ?? '';
        $this->email = $this->victim->email ?? '';
        $this->phone_number = $this->victim->phone ?? '';
        $this->state = $this->victim->state ?? '';
        $this->lga = $this->victim->lga ?? '';
        $this->nationality = $this->victim->nationality ?? '';
        $this->gender = $this->victim->gender ?? '';
    }

    public function update(): void
    {
        $this->validate();

        $this->victim->update([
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
            if ($this->victim->image) {
                $this->victim->image->update([
                    'path' => $this->temporaryUploadedFile($this->image, true),
                ]);
            } else {
                $this->victim->image()->create([
                    'path' => $this->temporaryUploadedFile($this->image, true),
                ]);
            }
        }

        $this->dispatch('victim_updated', $this->victim->toArray());
        flash()->success('Victim updated successfully');
        $this->reset();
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
        return view('livewire.app.complaints.edit.victim');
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
