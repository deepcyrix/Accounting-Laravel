<?php

use Illuminate\Console\Command;

test('fails if days input is string', function () {
    $this->artisan('maxima:due-dates string')
        ->expectsOutput('Argument days must be an integer. string given.')
        ->assertExitCode(Command::FAILURE);
});

test('fails if exclude is invalid', function () {
    $this->artisan('maxima:due-dates 1 --exclude=invalid')
        ->expectsOutput("One of the values in exclude is invalid. Use 'sales', 'progress-billing', and 'service'")
        ->assertExitCode(Command::FAILURE);
});

test('fails if exclude is number', function () {
    $this->artisan('maxima:due-dates 1 --exclude=invalid')
        ->expectsOutput("One of the values in exclude is invalid. Use 'sales', 'progress-billing', and 'service'")
        ->assertExitCode(Command::FAILURE);
});

test('fails one of exclude is invalid', function () {
    $this->artisan('maxima:due-dates 1 --exclude=invalid --exclude=progress-billing')
        ->expectsOutput("One of the values in exclude is invalid. Use 'sales', 'progress-billing', and 'service'")
        ->assertExitCode(Command::FAILURE);

    $this->artisan('maxima:due-dates 1 --exclude=progress-billing --exclude=invalid')
        ->expectsOutput("One of the values in exclude is invalid. Use 'sales', 'progress-billing', and 'service'")
        ->assertExitCode(Command::FAILURE);
});
