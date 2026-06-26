<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Car;
use Carbon\Carbon;

class AvailabilityCalculator
{
    public function calculate(int $year, int $month): array
    {

        $monthStart = Carbon::create($year, $month, 1)
            ->startOfMonth();

        $monthEnd = $monthStart->copy()
            ->endOfMonth();

        $cars = Car::query()
            ->where('company_id', 1)
            ->where('status', 1)
            ->where('is_deleted', '!=', 1)
            ->orderBy('car_id')
            ->get();

        $bookings = Booking::query()
            ->where('status', 1)
            ->where('end_date', '>', $monthStart)
            ->where('start_date', '<', $monthEnd)
            ->get();

        $bookingsByCar = $bookings->groupBy('car_id');

        $results = [];

        foreach ($cars as $car) {

            $carBookings = $bookingsByCar->get($car->car_id, collect());

            $freeDays = 0;
            $busyDays = 0;
            $serviceDays = 0;

            for (
                $day = $monthStart->copy();
                $day->month === $month;
                $day->addDay()
            ) {

                $status = $this->calculateDay(
                    $car->car_id,
                    $carBookings,
                    $day->copy()
                );




                match ($status) {
                    'free' => $freeDays++,
                    'busy' => $busyDays++,
                    'service' => $serviceDays++,
                };
            }

            $results[] = [
                'car_id' => $car->car_id,
                'name' => $car->name,
                'year' => $car->attribute_year,
                'body_type' => $car->body_type,
                'registration_number' => $car->registration_number,
                'free' => $freeDays,
                'service' => $serviceDays,
                'busy' => $busyDays,
                'all' => $monthStart->daysInMonth,
            ];
        }

        return $results;
    }

    private function calculateDay(
        int $carId,
            $bookings,
        Carbon $day
    ): string {

        $windowStart = $day->copy()->setTime(9, 0);
        $windowEnd = $day->copy()->setTime(21, 0);

        $intervals = [];
        $serviceFound = false;

        foreach ($bookings as $booking) {

            $start = Carbon::parse($booking->start_date);
            $end = Carbon::parse($booking->end_date);

            if (
                $start->gte($windowEnd) ||
                $end->lte($windowStart)
            ) {
                continue;
            }

            if ($booking->source === 'car-service') {
                $serviceFound = true;
            }

            if ($start->lt($windowStart)) {
                $start = $windowStart->copy();
            }

            if ($end->gt($windowEnd)) {
                $end = $windowEnd->copy();
            }

            $intervals[] = [
                'start' => $start,
                'end' => $end,
            ];
        }

        if (empty($intervals)) {
            return 'free';
        }

        usort($intervals, function ($a, $b) {
            return $a['start']->timestamp <=> $b['start']->timestamp;
        });

        $merged = [];

        foreach ($intervals as $interval) {

            if (empty($merged)) {
                $merged[] = $interval;
                continue;
            }

            $last = &$merged[count($merged) - 1];

            if ($interval['start']->lte($last['end'])) {

                if ($interval['end']->gt($last['end'])) {
                    $last['end'] = $interval['end'];
                }

            } else {
                $merged[] = $interval;
            }
        }

        $largestGap = 0;
        $cursor = $windowStart->copy();

        foreach ($merged as $interval) {

            $gap = $cursor->diffInMinutes($interval['start']);

            $largestGap = max($largestGap, $gap);

            $cursor = $interval['end']->copy();
        }

        $largestGap = max(
            $largestGap,
            $cursor->diffInMinutes($windowEnd)
        );

        if ($largestGap >= 540) {
            return 'free';
        }

        if ($serviceFound) {
            return 'service';
        }

        return 'busy';
    }
}
