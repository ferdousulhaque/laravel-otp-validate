<?php
declare(strict_types=1);

namespace Ferdous\OtpValidator\Tests\Feature;

use Ferdous\OtpValidator\Services\OtpService;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class OTPTest extends TestCase
{
    private OtpService $otpService;

    public function setUp(): void
    {
        $this->otpService = new OtpService();
    }

    #[DataProvider('dataProviderForOtpGenerate')]
    public function testOtpGenerate($digit, $expected): void
    {
        $random = $this->otpService->otpGenerator($digit);
        $this->assertTrue(strlen((string)$random) == $expected);
    }

    public function testOtpIsNumericAndNeverStartsWithZero(): void
    {
        for ($i = 0; $i < 2000; $i++) {
            $otp = $this->otpService->otpGenerator(6);
            $this->assertMatchesRegularExpression('/^[1-9][0-9]{5}$/', $otp);
        }
    }

    /**
     * @return int[]
     */
    public static function dataProviderForOtpGenerate(): array
    {
        return [
            [10, 10],
            [100, 100],
            [0,0],
            [-1,0]
        ];
    }
}
