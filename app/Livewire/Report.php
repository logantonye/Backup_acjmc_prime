<?php

namespace App\Livewire;

use App\Concerns\RateLimited;
use App\Concerns\ValidatesDateInputs;
use App\Models\Incident;
use App\Models\User;
use Illuminate\Validation\Rules\File;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;

#[Layout('components.layouts.dist')]
class Report extends Component
{
    use RateLimited, ValidatesDateInputs, WithFileUploads;

    public $first_name;

    public $last_name;

    public $email;

    public $phone;

    public $other;

    public $description;

    public $location;

    public $files;

    public $time;

    protected $dateInputFields = [
        'time',
    ];

    public function submit()
    {
        $this->validate();
        $this->ensureIsNotRateLimited(monitor: request()->ip(), attempts: 1);
        $incident = Incident::query()->create([
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'other' => $this->other,
            'description' => $this->description,
            'location' => $this->location,
            'happened_at' => $this->time,
        ]);
        collect($this->files)->each(function ($file) use ($incident) {
            if (! is_null($file)) {
                $incident->files()->create([
                    'path' => $file->store('incidents', 'public'),
                ]);
            }
        });
        try {
            User::query()
                ->whereHas('roles', function ($roleQuery) {
                    $roleQuery->where('name', 'admin')
                        ->whereHas('permissions', function ($permQuery) {
                            $permQuery->where('name', 'manage incidents');
                        });
                })
                ->get()->each(function ($user) {
                    $user->profile->notifications()->create([
                        'title' => 'New Incident Report',
                        'is_read' => false,
                        'link' => route('incidents.manage'),
                        'message' => 'A new incident report has just been submitted for you to look into',
                    ]);
                });
        } catch (\Throwable $th) {
            logger()->critical($th);
        }
        $this->reset();
        $this->limiterHit(request()->ip());
        flash()->success(title: 'Submitted', message: 'Your report has been logged successfully');
    }

    public function render()
    {
        return view('livewire.report');
    }

    protected function rules()
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'other' => 'nullable|string|max:255',
            'description' => 'required|string|max:1000',
            'location' => 'required|string|max:255',
            'files' => 'nullable|array',
            'files.*' => ['nullable', File::types([
                'application/pdf',
                'image/jpeg',
                'image/png',
                'image/jpg',
            ])],
            'time' => 'required|date|max:255',
        ];
    }
}
