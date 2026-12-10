<?php

use App\Enums\User\Role;
use App\Models\Tour;
use App\Models\User;
use App\Services\Tour\TourService;
use Illuminate\Http\UploadedFile;
use Mockery;

test('admin can submit a tour thumbnail as an uploaded file', function () {
    $admin = User::factory()->create([
        'role' => Role::ADMIN,
        'is_active' => true,
    ]);
    $thumbnail = UploadedFile::fake()->image('thumbnail.jpg');

    $service = Mockery::mock(TourService::class);
    $service->shouldReceive('createTour')
        ->once()
        ->with(Mockery::on(
            fn (array $data): bool => ($data['thumbnail'] ?? null) instanceof UploadedFile
                && $data['thumbnail']->getClientOriginalName() === 'thumbnail.jpg'
        ))
        ->andReturn(new Tour([
            'name' => 'Test Tour',
            'code' => 'TOUR-TEST',
            'slug' => 'test-tour',
        ]));

    $this->app->instance(TourService::class, $service);

    $response = $this->actingAs($admin, 'web')->post(route('api.v1.tours.store'), [
        'name' => 'Test Tour',
        'thumbnail' => $thumbnail,
    ]);

    $response->assertOk();
});
