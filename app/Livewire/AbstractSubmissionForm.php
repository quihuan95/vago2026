<?php

namespace App\Livewire;

use App\Livewire\Concerns\PersistsWizardStateInSession;
use App\Models\AbstractSubmission;
use App\Services\AbstractConfirmationService;
use App\Services\AbstractIdGenerator;
use App\Support\Countries;
use App\Support\SpecialtyTracks;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithFileUploads;

class AbstractSubmissionForm extends Component
{
    use PersistsWizardStateInSession;
    use WithFileUploads;

    public int $step = 1;

    public string $specialty = '';

    public string $track_other = '';

    public string $title = '';

    public string $authors = '';

    public string $email = '';

    public string $phone = '';

    public string $country = '';

    public string $institution = '';

    public string $submission_type = '';

    public string $presentation_type = '';

    public mixed $file = null;

    public ?string $file_path = null;

    public bool $submitted = false;

    public ?string $abstract_id = null;

    public function mount(): void
    {
        $this->mountPersistsWizardStateInSession();

        if (app()->isLocal() && request()->filled('preview')) {
            $this->step = (int) request('preview', 1);
            if ($this->step >= 5) {
                $this->submitted = true;
                $this->abstract_id = 'VAGO26-SUR-000';
            }
        }
    }

    protected function wizardSessionKey(): string
    {
        return 'wizard.abstract';
    }

    protected function wizardPersistableProperties(): array
    {
        return [
            'step', 'specialty', 'track_other', 'title', 'authors', 'email', 'phone',
            'country', 'institution', 'submission_type', 'presentation_type', 'file_path',
        ];
    }

    public function rulesForStep(int $step): array
    {
        return match ($step) {
            1 => [
                'specialty' => ['required', 'in:'.implode(',', array_keys(SpecialtyTracks::all()))],
                'track_other' => [$this->specialty === 'OTH' ? 'required' : 'nullable', 'string', 'max:255'],
            ],
            2 => [
                'title' => ['required', 'string', 'max:500'],
                'authors' => ['required', 'string', 'max:2000'],
                'submission_type' => ['required', 'in:free_paper,case_report,poster'],
                'presentation_type' => ['required', 'in:oral,poster,either'],
            ],
            3 => [
                'email' => ['required', 'email', 'max:255'],
                'phone' => ['required', 'string', 'max:50'],
                'country' => ['required', 'string', 'max:16'],
                'institution' => ['required', 'string', 'max:255'],
            ],
            4 => [
                'file' => [$this->file_path ? 'nullable' : 'required', 'file', 'mimes:doc,docx', 'max:10240'],
            ],
            default => [],
        };
    }

    public function nextStep(): void
    {
        $this->validate($this->rulesForStep($this->step));

        if ($this->step === 4 && $this->file) {
            $this->file_path = $this->file->store('abstracts', 'public');
            $this->file = null;
        }

        $this->step++;
        $this->persistWizardState();
    }

    public function previousStep(): void
    {
        $this->step = max(1, $this->step - 1);
        $this->persistWizardState();
    }

    public function submit(AbstractIdGenerator $ids, AbstractConfirmationService $mail): void
    {
        $this->validate($this->rulesForStep(4));

        if ($this->file && ! $this->file_path) {
            $this->file_path = $this->file->store('abstracts', 'public');
            $this->file = null;
        }

        $formLanguage = Countries::isVietnam($this->country) ? 'vi' : 'en';

        $submission = DB::transaction(function () use ($ids, $formLanguage) {
            return AbstractSubmission::query()->create([
                'abstract_id' => $ids->generate($this->specialty),
                'specialty' => strtoupper($this->specialty),
                'track_other' => $this->specialty === 'OTH' ? $this->track_other : null,
                'title' => $this->title,
                'authors' => $this->authors,
                'email' => $this->email,
                'phone' => $this->phone,
                'country' => $this->country,
                'institution' => $this->institution,
                'submission_type' => $this->submission_type,
                'presentation_type' => $this->presentation_type,
                'file_path' => $this->file_path,
                'form_language' => $formLanguage,
            ]);
        });

        $mail->send($submission);

        $this->abstract_id = $submission->abstract_id;
        $this->submitted = true;
        $this->step = 5;
        $this->clearWizardState();
    }

    public function render()
    {
        return view('livewire.abstract-submission-form', [
            'countries' => Countries::forSelect(),
            'tracks' => SpecialtyTracks::forSelect(),
        ]);
    }
}
