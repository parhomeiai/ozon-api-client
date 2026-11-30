<?php

namespace Escorp\OzonApiClient\Dto\V3\Postings;

/**
 * Дополнительные поля, которые нужно добавить в ответ.
 */
class PostingsRequestWithDto
{
    /**
     * true, чтобы добавить в ответ данные аналитики.
     * @var bool|null
     */
    public ?bool $analyticsData = null;

    /**
     * true, чтобы добавить в ответ штрихкоды отправления.
     * @var bool|null
     */
    public ?bool $barcodes = null;

    /**
     * true, чтобы добавить в ответ финансовые данные
     * @var bool|null
     */
    public ?bool $financialData = null;

    /**
     * true, чтобы добавить в ответ юридическую информацию.
     * @var bool|null
     */
    public ?bool $legalInfo = null;

    /**
     * Добавить в ответ данные о продуктах и их экземплярах.
     * @var bool|null
     */
    public ?bool $product_exemplars = null;

    /**
     * Добавить в ответ номера связанных отправлений. Связанные отправления — те, на которое было разделено родительское отправление при сборке.
     * @var bool|null
     */
    public ?bool $related_postings = null;

    /**
     * Выполнить транслитерацию возвращаемых значений.
     * @var bool|null
     */
    public ?bool $translit = null;


    function __construct(?bool $analyticsData, ?bool $barcodes, ?bool $financialData, ?bool $legalInfo, ?bool $productExemplars, ?bool $relatedPostings, ?bool $translit) {
        $this->analyticsData = $analyticsData;
        $this->barcodes = $barcodes;
        $this->financialData = $financialData;
        $this->legalInfo = $legalInfo;
        $this->product_exemplars = $productExemplars;
        $this->related_postings = $relatedPostings;
        $this->translit = $translit;
    }




    /**
     *
     * @return array
     */
    public function toArray(): array
    {
        return array_filter([
            'analyticsData' => $this->analyticsData,
            'barcodes' => $this->barcodes,
            'financialData' => $this->financialData,
            'legalInfo' => $this->legalInfo,
            'product_exemplars' => $this->product_exemplars,
            'related_postings' => $this->related_postings,
            'translit' => $this->translit,
        ], fn($v) => $v !== null);
    }
}
