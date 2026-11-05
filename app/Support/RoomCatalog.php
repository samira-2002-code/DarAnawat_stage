<?php

namespace App\Support;

use App\Models\Reservation;

class RoomCatalog
{
    public const PRICES = [
        'single' => 800,
        'double' => 1200,
        'triple' => 1500,
        'suite' => 1200,
    ];

    private const PHOTO_GALLERIES = [
        'single' => ['room1.jpg', 'CH VERT.jpg', 'ch2.jpg'],
        'double' => ['ROOMS 1.jpg', 'DOUBLE.jpg', 'DOUBLE 3.jpg', 'CH2D.jpg', 'D2.jpg', 'D3.jpg'],
        'triple' => ['HT1.jpg', 'T5.jpg', 'CH3.jpg'],
        'suite' => ['C1.jpg', 'C2.jpg', 'CH4.jpg', 'CH4VERT.jpg', 'CH5.jpg'],
    ];

    public static function all(): array
    {
        $galleries = [];

        foreach (self::PHOTO_GALLERIES as $slug => $photos) {
            $galleries[$slug] = array_map(
                fn (string $photo): string => asset('images/rooms/' . $photo),
                $photos
            );
        }

        $surfaces = [
            'single' => '18 m²',
            'double' => '24 m²',
            'suite' => '38 m²',
        ];

        $rooms = [];

        foreach (Reservation::ROOM_CAPACITIES as $slug => $capacity) {
            $rooms[$slug] = [
                'slug' => $slug,
                'price' => self::PRICES[$slug],
                'capacity' => $capacity,
                'surface' => $surfaces[$slug] ?? null,
                'image' => $galleries[$slug][0],
                'gallery' => $galleries[$slug],
            ];
        }

        return $rooms;
    }
}
