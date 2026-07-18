<?php

namespace App\Livewire\Concerns;

use Livewire\Attributes\On;

trait PersistsWizardStateInSession
{
    abstract protected function wizardSessionKey(): string;

    /**
     * @return list<string>
     */
    abstract protected function wizardPersistableProperties(): array;

    protected function persistWizardState(): void
    {
        $payload = [];
        foreach ($this->wizardPersistableProperties() as $property) {
            $payload[$property] = $this->{$property} ?? null;
        }

        session([$this->wizardSessionKey() => $payload]);
    }

    protected function restoreWizardState(): void
    {
        $payload = session($this->wizardSessionKey(), []);

        if (! is_array($payload) || $payload === []) {
            return;
        }

        foreach ($this->wizardPersistableProperties() as $property) {
            if (array_key_exists($property, $payload)) {
                $this->{$property} = $payload[$property];
            }
        }
    }

    protected function clearWizardState(): void
    {
        session()->forget($this->wizardSessionKey());
    }

    public function mountPersistsWizardStateInSession(): void
    {
        if (session()->pull($this->wizardSessionKey().'._restore', false)) {
            $this->restoreWizardState();
        } elseif (! request()->boolean('preview')) {
            // Fresh page load: clear previous wizard unless restoring after locale switch
            $this->clearWizardState();
        }
    }

    #[On('persist-wizard-before-locale-switch')]
    public function persistBeforeLocaleSwitch(): void
    {
        $this->persistWizardState();
        session([$this->wizardSessionKey().'._restore' => true]);
    }
}
