<?php

namespace Escorp\OzonApiClient\Dto\V4\Postings;

/**
 * Штрихкоды отправления
 */
class PostingBarcodesDTO
{
    /**
     * Нижний штрихкод на маркировке отправления.
     * @var string|null
     */
    public ?string $lower_barcode;

    /**
     * Верхний штрихкод на маркировке отправления.
     * @var string|null
     */
    public ?string $upper_barcode;

    /**
     *
     * @param string|null $lower_barcode
     * @param string|null $upper_barcode
     */
    function __construct(?string $lower_barcode, ?string $upper_barcode) {
        $this->lower_barcode = $lower_barcode;
        $this->upper_barcode = $upper_barcode;
    }

        /**
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['lower_barcode'] ?? null,
            $data['upper_barcode'] ?? null
        );
    }



}
