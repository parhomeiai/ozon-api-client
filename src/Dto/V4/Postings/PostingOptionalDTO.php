<?php

namespace Escorp\OzonApiClient\Dto\V4\Postings;

/**
 * Остаток на складе
 */
class PostingOptionalDTO
{

    /**
     * Список товаров с возможной маркировкой.
     * @var array
     */
    public array $products_with_possible_mandatory_mark;

    function __construct(array $products_with_possible_mandatory_mark) {
        $this->products_with_possible_mandatory_mark = $products_with_possible_mandatory_mark;
    }

        /**
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['products_with_possible_mandatory_mark'] ?? []
        );
    }



}
