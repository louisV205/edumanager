<?php

namespace Tests\Unit;

use App\Services\GradebookService;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class GradebookServiceTest extends TestCase
{
    private GradebookService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new GradebookService;
    }

    /**
     * @return array<string, array{float, float, float, float, float, string, string}>
     */
    public static function validScoresProvider(): array
    {
        return [
            'toi_da_10_xep_loai_A' => [10.0, 10.0, 10.0, 10.0, 4.0, 'A', 'Đạt'],
            'trong_so_873' => [9.0, 8.5, 8.8, 8.73, 4.0, 'A', 'Đạt'],
            'trong_so_400' => [10.0, 0.0, 5.0, 4.0, 1.0, 'D', 'Đạt'],
            'duoi_4' => [3.99, 3.99, 3.99, 3.99, 0.0, 'F', 'Học lại'],
            'duoi_5' => [4.99, 4.99, 4.99, 4.99, 1.0, 'D', 'Đạt'],
            'duoi_5_5' => [5.49, 5.49, 5.49, 5.49, 1.5, 'D+', 'Đạt'],
            'duoi_6_5' => [6.49, 6.49, 6.49, 6.49, 2.0, 'C', 'Đạt'],
            'duoi_7' => [6.99, 6.99, 6.99, 6.99, 2.5, 'C+', 'Đạt'],
            'duoi_8' => [7.99, 7.99, 7.99, 7.99, 3.0, 'B', 'Đạt'],
            'duoi_8_5' => [8.49, 8.49, 8.49, 8.49, 3.5, 'B+', 'Đạt'],
            'bien_8_5_xep_loai_A' => [8.5, 8.5, 8.5, 8.5, 4.0, 'A', 'Đạt'],
            'bien_8_0_xep_loai_B_cong' => [8.0, 8.0, 8.0, 8.0, 3.5, 'B+', 'Đạt'],
            'bien_7_0_xep_loai_B' => [7.0, 7.0, 7.0, 7.0, 3.0, 'B', 'Đạt'],
            'bien_6_5_xep_loai_C_cong' => [6.5, 6.5, 6.5, 6.5, 2.5, 'C+', 'Đạt'],
            'bien_5_5_xep_loai_C' => [5.5, 5.5, 5.5, 5.5, 2.0, 'C', 'Đạt'],
            'bien_5_0_xep_loai_D_cong' => [5.0, 5.0, 5.0, 5.0, 1.5, 'D+', 'Đạt'],
            'bien_4_0_xep_loai_D' => [4.0, 4.0, 4.0, 4.0, 1.0, 'D', 'Đạt'],
            'tong_duoi_4_hoc_lai_F' => [3.0, 4.0, 4.0, 3.9, 0.0, 'F', 'Học lại'],
            'cuoi_ky_duoi_4_du_tong_cao_van_F' => [10.0, 10.0, 3.5, 6.1, 0.0, 'F', 'Học lại'],
            'diem_0_hoc_lai_F' => [0.0, 0.0, 0.0, 0.0, 0.0, 'F', 'Học lại'],
        ];
    }

    #[DataProvider('validScoresProvider')]
    public function test_scores_calculates_gpa_letter_grade_and_status_for_valid_inputs(
        float $attendance,
        float $midterm,
        float $finalExam,
        float $expectedTotal,
        float $expectedGpa,
        string $expectedLetter,
        string $expectedStatus
    ): void {
        // Arrange
        $input = [
            'attendance' => $attendance,
            'midterm' => $midterm,
            'final_exam' => $finalExam,
        ];

        // Act
        $result = $this->service->scores($input);

        // Assert
        $this->assertSame($expectedTotal, $result['final_score']);
        $this->assertEquals($expectedGpa, $result['gpa_score']);
        $this->assertSame($expectedLetter, $result['letter_grade']);
        $this->assertSame($expectedStatus, $result['status']);
    }

    /**
     * @return array<string, array{array{attendance?: float|null, midterm?: float|null, final_exam?: float|null}}>
     */
    public static function missingComponentProvider(): array
    {
        return [
            'thieu_chuyen_can' => [['attendance' => null, 'midterm' => 8.0, 'final_exam' => 8.0]],
            'thieu_giua_ky' => [['attendance' => 8.0, 'midterm' => null, 'final_exam' => 8.0]],
            'thieu_cuoi_ky' => [['attendance' => 8.0, 'midterm' => 8.0, 'final_exam' => null]],
            'du_lieu_rong' => [[]],
        ];
    }

    #[DataProvider('missingComponentProvider')]
    public function test_scores_returns_unpublished_when_any_component_is_missing(array $input): void
    {
        // Act
        $result = $this->service->scores($input);

        // Assert
        $this->assertNull($result['final_score']);
        $this->assertNull($result['gpa_score']);
        $this->assertNull($result['letter_grade']);
        $this->assertSame('Chưa công bố', $result['status']);
    }
}
