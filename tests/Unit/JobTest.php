<?php
use App\Models\Employer;
use App\Models\Job;
/* test('example', function () {
    expect(true)->toBeTrue();
}); */

it('belongs to an employer', function () {

    //Arrange
    $employer = Employer::factory()->create();
    $job = Job::factory()->create([
        'employer_id' => $employer->id,
    ]);

    //Act & Asseert
    expect($job->employer->is($employer))->toBeTrue();
 
});


it('can have tags', function(){
    $job = Job::factory()->create();

    $job->tag('php');

    expect($job->tags)->toHaveCount(1);
});