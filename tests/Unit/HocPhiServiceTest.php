<?php

namespace Tests\Unit;

use App\Services\HocPhiService;
use Illuminate\Support\Collection;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class HocPhiServiceTest extends TestCase
{
    /**
     * @return array<string, array{string, string}>
     */
    public static function academicYearProvider(): array
    {
        return [
            'gach_ngang_chuan' => ['2026-2027', '2026-2027'],
            'en_dash_va_khoang_trang' => ['2026 – 2027', '2026-2027'],
            'em_dash' => ['2026—2027', '2026-2027'],
        ];
    }

    #[DataProvider('academicYearProvider')]
    public function test_year_normalizes_dashes_and_spaces(string $input, string $expected): void
    {
        // Act
        $result = HocPhiService::year($input);

        // Assert
        $this->assertSame($expected, $result);
    }

    public function test_money_formats_vietnamese_currency_and_handles_null_or_zero(): void
    {
        // Assert
        $this->assertSame('—', HocPhiService::money(null));
        $this->assertSame('0 đ', HocPhiService::money(0));
        $this->assertSame('1.650.000 đ', HocPhiService::money(1650000));
        $this->assertSame('550.000 đ', HocPhiService::money('550000'));
    }

    public function test_preview_generates_deterministic_hash_and_detects_line_changes(): void
    {
        // Arrange
        $originalLines = new Collection([
            ['section_code' => 'INT3306.01', 'credits' => 3, 'price_per_credit' => 550000, 'amount' => 1650000],
        ]);
        $sameLines = new Collection([
            ['section_code' => 'INT3306.01', 'credits' => 3, 'price_per_credit' => 550000, 'amount' => 1650000],
        ]);
        $modifiedLines = new Collection([
            ['section_code' => 'INT3306.01', 'credits' => 3, 'price_per_credit' => 600000, 'amount' => 1800000],
        ]);

        // Act
        $hash1 = HocPhiService::preview($originalLines);
        $hash2 = HocPhiService::preview($sameLines);
        $hash3 = HocPhiService::preview($modifiedLines);

        // Assert
        $this->assertSame(64, strlen($hash1));
        $this->assertSame($hash1, $hash2);
        $this->assertNotSame($hash1, $hash3);
    }
}
