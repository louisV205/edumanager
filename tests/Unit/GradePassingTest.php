<?php

namespace Tests\Unit;

use App\Models\Grade;
use PHPUnit\Framework\TestCase;

class GradePassingTest extends TestCase
{
    public function test_grade_passes_when_total_and_exam_are_at_least_four(): void
    {
        // Arrange
        $total = 4.0;
        $exam = 4.0;

        // Act
        $result = Grade::isPassing($total, $exam);

        // Assert
        $this->assertTrue($result);
    }

    public function test_grade_fails_when_total_passes_but_exam_is_below_four(): void
    {
        // Arrange
        $total = 5.8;
        $exam = 3.0;

        // Act
        $result = Grade::isPassing($total, $exam);

        // Assert
        $this->assertFalse($result);
    }

    public function test_grade_fails_when_total_is_below_four_even_if_exam_passes(): void
    {
        // Arrange
        $total = 3.99;
        $exam = 4.0;

        // Act
        $result = Grade::isPassing($total, $exam);

        // Assert
        $this->assertFalse($result);
    }

    public function test_grade_fails_when_both_scores_are_zero(): void
    {
        // Arrange
        $total = 0.0;
        $exam = 0.0;

        // Act
        $result = Grade::isPassing($total, $exam);

        // Assert
        $this->assertFalse($result);
    }
}
