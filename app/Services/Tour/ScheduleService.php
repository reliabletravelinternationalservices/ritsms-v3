<?php

declare(strict_types=1);

namespace App\Services\Tour;

use App\DTOs\Tours\ScheduleData;
use App\Models\Tour;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ScheduleService
{

    public function update(Tour $tour, array $data): Tour
    {
        $schedules = ScheduleData::collect($data['schedules']);

        return DB::transaction(function () use ($tour, $schedules) {

            $existingSchedules = $tour->schedules()
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $submittedIds = [];

            foreach ($schedules as $scheduleData) {
                if ($scheduleData->id !== null) {
                    $schedule = $existingSchedules->get($scheduleData->id);

                    if (! $schedule) {
                        throw ValidationException::withMessages([
                            'schedules' => 'One or more schedules do not belong to this tour.',
                        ]);
                    }

                    $schedule->update($scheduleData->toArray());

                    $submittedIds[] = $schedule->id;

                    continue;
                }

                $schedule = $tour->schedules()->create(
                    $scheduleData->toArray()
                );

                $submittedIds[] = $schedule->id;
            }

            $tour->schedules()
                ->whereNotIn('id', $submittedIds)
                ->delete();

            return $tour->load('schedules');
        });
    }
}
