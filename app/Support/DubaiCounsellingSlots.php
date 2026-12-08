<?php

namespace App\Support;

use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DubaiCounsellingSlots
{
    /**
     * @return list<array{id: int, value: string, capacity: int, booked: int, remaining: int, blocked: bool, full: bool}>
     */
    public function all(): array
    {
        $counts = DB::table('dubai_counselling_bookings')
            ->selectRaw('slot_id, count(*) as booked')
            ->groupBy('slot_id');

        return DB::table('dubai_counselling_slots as slots')
            ->leftJoinSub($counts, 'bookings', 'bookings.slot_id', '=', 'slots.id')
            ->select(['slots.id', 'slots.slot', 'slots.capacity', 'slots.is_blocked'])
            ->selectRaw('coalesce(bookings.booked, 0) as booked')
            ->orderBy('slots.id')
            ->get()
            ->map(function (object $slot): array {
                $capacity = (int) $slot->capacity;
                $booked = (int) $slot->booked;
                $blocked = (bool) $slot->is_blocked;

                return [
                    'id' => (int) $slot->id,
                    'value' => $slot->slot,
                    'capacity' => $capacity,
                    'booked' => $booked,
                    'remaining' => max(0, $capacity - $booked),
                    'blocked' => $blocked,
                    'full' => $blocked || $booked >= $capacity,
                ];
            })
            ->all();
    }

    /**
     * Atomically reserve a slot and save the enquiry that owns the reservation.
     *
     * @param  Closure(): int  $createEnquiry
     */
    public function reserve(string $value, Closure $createEnquiry): int
    {
        return DB::transaction(function () use ($value, $createEnquiry): int {
            $slot = DB::table('dubai_counselling_slots')
                ->where('slot', $value)
                ->lockForUpdate()
                ->first();

            $booked = $slot ? DB::table('dubai_counselling_bookings')->where('slot_id', $slot->id)->count() : 0;

            if (! $slot || $slot->is_blocked || $booked >= $slot->capacity) {
                throw ValidationException::withMessages([
                    'time_slot' => 'That counselling time is now full. Please choose another slot.',
                ]);
            }

            $enquiryId = $createEnquiry();

            DB::table('dubai_counselling_bookings')->insert([
                'slot_id' => $slot->id,
                'enquiry_id' => $enquiryId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return $enquiryId;
        }, 3);
    }
}
