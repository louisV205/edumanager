<?php

namespace Tests\Unit;

use App\Services\XepLichService;
use PHPUnit\Framework\TestCase;

class XepLichServiceTest extends TestCase
{
    public function test_slot_combines_date_time_and_room_correctly(): void
    {
        // Arrange
        $service = new XepLichService;
        $input = [
            'date' => '2026-11-20',
            'start_time' => '07:30',
            'end_time' => '09:30',
            'room' => 'A203',
        ];

        // Act
        $slot = $service->slot($input);

        // Assert
        $this->assertSame([
            'starts_at' => '2026-11-20 07:30',
            'ends_at' => '2026-11-20 09:30',
            'room' => 'A203',
        ], $slot);
    }
}
