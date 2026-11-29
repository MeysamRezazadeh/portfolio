<?php

use App\Models\Project;

it('shows the home page', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Meysam Rezazadeh');
});

it('only lists projects that have a showcase', function () {
    Project::factory()->create(['title' => 'Shown Project', 'showcase' => ['summary' => 'On the page.']]);
    Project::factory()->create(['title' => 'Secret Project', 'showcase' => null]);

    $this->get('/')
        ->assertSee('Shown Project')
        ->assertDontSee('Secret Project');
});

it('redirects the old pages', function (string $from, string $to) {
    $this->get($from)->assertRedirect($to);
})->with([
    ['/about', '/#how'],
    ['/work', '/#work'],
    ['/contact', '/#contact'],
]);

it('downloads the cv', function () {
    $file = storage_path('framework/testing/cv.pdf');
    @mkdir(dirname($file), 0777, true);
    file_put_contents($file, '%PDF-1.4');
    config(['portfolio.cv_path' => $file]);

    $this->get('/cv/download')->assertOk();

    unlink($file);
});

it('sends people to the contact section when there is no cv', function () {
    config(['portfolio.cv_path' => storage_path('framework/testing/missing.pdf')]);

    $this->get('/cv/download')->assertRedirect('/#contact');
});
