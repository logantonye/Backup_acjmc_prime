<?php

use App\Models\User;
use Livewire\Livewire;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
});

it('read more component renders correctly for short text', function () {
    $shortText = 'This is a short description.';

    $component = Blade::render('<x-read-more :text="$text" :limit="200" />', [
        'text' => $shortText
    ]);

    expect($component)
        ->toContain($shortText)
        ->not->toContain('Read more')
        ->not->toContain('Read less');
});

it('read more component renders correctly for long text', function () {
    $longText = str_repeat('This is a very long description that exceeds the limit. ', 10);

    $component = Blade::render('<x-read-more :text="$text" :limit="200" />', [
        'text' => $longText
    ]);

    expect($component)
        ->toContain('Read more')
        ->toContain('x-data="{ expanded: false }"')
        ->toContain('x-show="!expanded"')
        ->toContain('x-show="expanded"');
});

it('read more component has proper attributes', function () {
    $text = 'Test text for read more component';

    $component = Blade::render('<x-read-more :text="$text" :limit="10" class="custom-class" />', [
        'text' => $text
    ]);

    expect($component)
        ->toContain('class="custom-class"')
        ->toContain('Read more');
});

it('read more component handles empty text', function () {
    $component = Blade::render('<x-read-more :text="$text" :limit="200" />', [
        'text' => ''
    ]);

    expect($component)
        ->not->toContain('Read more')
        ->not->toContain('Read less');
});
