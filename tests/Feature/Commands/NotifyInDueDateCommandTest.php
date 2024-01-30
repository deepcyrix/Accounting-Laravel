<?php

namespace Tests\Feature\Commands;

use Illuminate\Console\Command;
use Tests\TestCase;

// This class only test all each possible error input commands, and not the notification
class NotifyInDueDateCommandTest extends TestCase
{
    /**
     * A basic feature test example.
     *
     * @return void
     */
    public function test_fails_if_days_input_is_string()
    {
        $this->artisan('maxima:due-dates string')
            ->expectsOutput('Argument days must be an integer. string given.')
            ->assertExitCode(Command::FAILURE);
    }

    public function test_fails_if_exclude_is_invalid()
    {
        $this->artisan('maxima:due-dates 1 --exclude=invalid')
            ->expectsOutput("One of the values in exclude is invalid. Use 'sales', 'progress-billing', and 'service'")
            ->assertExitCode(Command::FAILURE);
    }

    public function test_fails_if_exclude_is_number()
    {
        $this->artisan('maxima:due-dates 1 --exclude=invalid')
            ->expectsOutput("One of the values in exclude is invalid. Use 'sales', 'progress-billing', and 'service'")
            ->assertExitCode(Command::FAILURE);
    }

    public function test_fails_one_of_exclude_is_invalid()
    {
        $this->artisan('maxima:due-dates 1 --exclude=invalid --exclude=progress-billing')
            ->expectsOutput("One of the values in exclude is invalid. Use 'sales', 'progress-billing', and 'service'")
            ->assertExitCode(Command::FAILURE);

        $this->artisan('maxima:due-dates 1 --exclude=progress-billing --exclude=invalid')
            ->expectsOutput("One of the values in exclude is invalid. Use 'sales', 'progress-billing', and 'service'")
            ->assertExitCode(Command::FAILURE);
    }
}
