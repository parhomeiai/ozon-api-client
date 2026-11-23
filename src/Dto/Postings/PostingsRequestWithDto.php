<?php

namespace Escorp\OzonApiClient\Dto\Postings;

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
     *
     * @param bool|null $analyticsData
     * @param bool|null $barcodes
     * @param bool|null $financialData
     * @param bool|null $legalInfo
     */
    function __construct(?bool $analyticsData, ?bool $barcodes, ?bool $financialData, ?bool $legalInfo) {
        $this->analyticsData = $analyticsData;
        $this->barcodes = $barcodes;
        $this->financialData = $financialData;
        $this->legalInfo = $legalInfo;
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
        ], fn($v) => $v !== null);
    }
}
