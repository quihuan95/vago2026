<?php

namespace Tests\Feature;

use App\Livewire\RegistrationForm;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class RegistrationFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_wizard_advances_from_category_step(): void
    {
        Livewire::test(RegistrationForm::class)
            ->assertSet('step', 1)
            ->set('category', 'independent_delegate')
            ->call('nextStep')
            ->assertSet('step', 2)
            ->assertHasNoErrors();
    }

    public function test_category_is_required_on_step_one(): void
    {
        Livewire::test(RegistrationForm::class)
            ->call('nextStep')
            ->assertHasErrors(['category']);
    }
}
