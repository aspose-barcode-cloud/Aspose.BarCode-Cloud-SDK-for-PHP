<?php

declare(strict_types=1);

use Aspose\BarCode\Model\BarcodeImageParams;
use Aspose\BarCode\Model\Pdf417Params;
use Aspose\BarCode\Model\QrParams;
use PHPUnit\Framework\TestCase;

/**
 * Offline checks that valid() agrees with listInvalidProperties() for unset optional numbers.
 */
class ModelValidationTest extends TestCase
{
    public function testOptionalNumberBoundsAllowNull(): void
    {
        foreach ([new BarcodeImageParams(), new QrParams(), new Pdf417Params()] as $params) {
            self::assertSame([], $params->listInvalidProperties(), get_class($params));
            self::assertTrue($params->valid(), get_class($params));
        }
    }

    public function testOptionalNumberBoundsAreStillChecked(): void
    {
        $params = new QrParams(['qr_aspect_ratio' => 2.0]);

        self::assertSame(
            ["invalid value for 'qr_aspect_ratio', must be smaller than or equal to 1."],
            $params->listInvalidProperties()
        );
        self::assertFalse($params->valid());
    }
}
