<?php

declare(strict_types=1);

namespace App\Services\Tour;

use App\DTOs\Tours\ItineraryData;
use App\Models\Tour;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ItineraryService
{
    /**
     * Synchronize a tour's itinerary with the submitted data.
     *
     * Existing days are updated, new days are created,
     * and removed days are deleted.
     *
     * @param array<int, array<string, mixed>> $data
     */
    public function update(Tour $tour, array $data): Tour
    {
        $itinerary = ItineraryData::collect($data);

        return DB::transaction(function () use ($tour, $itinerary) {
            $existingDays = $this->getExistingDays($tour);
            $submittedIds = $this->saveItineraryDays(
                $tour,
                $itinerary,
                $existingDays,
            );
            $this->deleteRemovedDays($tour, $submittedIds);

            return $tour->refresh();
        });
    }

    /**
     * Retrieve existing itinerary days belonging to the tour.
     *
     * Locking prevents concurrent transactions from modifying
     * these records while synchronization is in progress.
     */
    private function getExistingDays(Tour $tour)
    {
        return $tour->itinerary()
            ->lockForUpdate()
            ->get()
            ->keyBy('id');
    }

    /**
     * Update existing itinerary days and create new ones.
     *
     * The submitted order determines the new day numbers.
     *
     * @param array<int, ItineraryData> $itinerary
     * @param \Illuminate\Support\Collection $existingDays
     * @return array<int, int>
     */
    private function saveItineraryDays(
        Tour $tour,
        array $itinerary,
        $existingDays,
    ): array {
        $submittedIds = [];

        foreach ($itinerary as $index => $day) {
            $attributes = [
                ...$day->toArray(),
                'day_no' => $index + 1,
            ];

            if ($day->id !== null) {
                $existingDay = $existingDays->get($day->id);
                if (! $existingDay) {
                    throw ValidationException::withMessages([
                        'itinerary' => 'Invalid itinerary record.',
                    ]);
                }
                $existingDay->fill($attributes);
                $existingDay->save();
                $submittedIds[] = $existingDay->id;
                continue;
            }
            $newDay = $tour->itinerary()->create($attributes);
            $submittedIds[] = $newDay->id;
        }
        return $submittedIds;
    }

    /**
     * Delete itinerary days that are no longer included in the submitted list.
     *
     * If the submitted list is empty, all existing days are deleted.
     * If the model uses SoftDeletes, these records will be soft-deleted.
     *
     * @param array<int, int> $submittedIds
     */
    private function deleteRemovedDays(
        Tour $tour,
        array $submittedIds,
    ): void {
        $tour->itinerary()
            ->whereNotIn('id', $submittedIds)
            ->delete();
    }
}
