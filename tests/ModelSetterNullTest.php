<?php

declare(strict_types=1);

use Aspose\BarCode\Model\BatchGenerateItem;
use Aspose\BarCode\Model\BatchGenerateRequest;
use Aspose\BarCode\Model\EncodeData;
use Aspose\BarCode\Model\QrParams;
use Aspose\BarCode\Model\RecognizeBase64Request;
use Aspose\BarCode\Model\ScanBase64Request;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Setters of validated model properties: a required property must reject null, while an
 * optional one must still accept it.
 */
final class ModelSetterNullTest extends TestCase
{
    /**
     * Required properties that carry length or item-count validation.
     *
     * @return list<array{class-string, string}>
     */
    public static function requiredSetterProvider(): array
    {
        return [
            [EncodeData::class, 'setData'],
            [BatchGenerateRequest::class, 'setItems'],
            [RecognizeBase64Request::class, 'setFileBase64'],
            [ScanBase64Request::class, 'setFileBase64'],
        ];
    }

    /**
     * Optional properties that carry length or range validation.
     *
     * @return list<array{class-string, string}>
     */
    public static function optionalSetterProvider(): array
    {
        return [
            [BatchGenerateItem::class, 'setFileName'],
            [QrParams::class, 'setQrAspectRatio'],
        ];
    }

    /**
     * @param class-string $modelClass
     */
    #[DataProvider('requiredSetterProvider')]
    public function testRequiredSetterRejectsNull(string $modelClass, string $setter): void
    {
        $this->expectException(\InvalidArgumentException::class);

        (new $modelClass())->$setter(null);
    }

    /**
     * @param class-string $modelClass
     */
    #[DataProvider('optionalSetterProvider')]
    public function testOptionalSetterAcceptsNull(string $modelClass, string $setter): void
    {
        $model = new $modelClass();

        $this->assertSame($model, $model->$setter(null));
    }
}
