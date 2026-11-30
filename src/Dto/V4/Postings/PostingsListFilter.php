<?php

namespace Escorp\OzonApiClient\Dto\V4\Postings;

/**
 * Параметры фильтрации для запроса Получить список необработанных отправлений
 */
class PostingsListFilter
{
    /**
     * Время, до которого продавцу нужно собрать заказ. Начало периода.
     * @var string|null
     */
    public ?string $cutoffFrom = null;

    /**
     * Время, до которого продавцу нужно собрать заказ. Конец периода.
     * @var string|null
     */
    public ?string $cutoffTo = null;

    /**
     * Минимальная дата передачи отправления в доставку.
     * @var string|null
     */
    public ?string $deliveringDateFrom;

    /**
     * Максимальная дата передачи отправления в доставку.
     * @var string|null
     */
    public ?string $deliveringDateTo = null;

    /**
     * Идентификатор способа доставки.
     * @var array
     */
    public array $deliveryMethodIds = [];

    /**
     * Период, в который последний раз изменялся статус отправления.
     * @var LastChangedStatusDate|null
     */
    public ?LastChangedStatusDate $lastChangedStatusDate;

    /**
     * Идентификатор службы доставки
     * @var array
     */
    public array $providerIds = [];

    /**
     * Статус отправления: acceptance_in_progress — идёт приёмка; awaiting_approve — ожидает подтверждения; awaiting_packaging — ожидает упаковки; awaiting_registration —ожидает регистрации; awaiting_deliver — ожидает отгрузки; arbitration — арбитраж; client_arbitration — клиентский арбитраж доставки; delivering — доставляется; driver_pickup — у водителя; not_accepted — не принято на сортировочном центре.
     * @var array
     */
    public array $statuses = [];

    /**
     * Идентификатор склада
     * @var array
     */
    public array $warehouseIds = [];


    function __construct(?string $cutoffFrom = null, ?string $cutoffTo = null, ?string $deliveringDateFrom = null, ?string $deliveringDateTo = null, array $deliveryMethodIds = [], ?LastChangedStatusDate $lastChangedStatusDate = null, array $providerIds = [], array $statuses = [], array $warehouseIds = [])
    {
        $this->cutoffFrom = $cutoffFrom;
        $this->cutoffTo = $cutoffTo;
        $this->deliveringDateFrom = $deliveringDateFrom;
        $this->deliveringDateTo = $deliveringDateTo;
        $this->deliveryMethodIds = $deliveryMethodIds;
        $this->lastChangedStatusDate = $lastChangedStatusDate;
        $this->providerIds = $providerIds;
        $this->statuses = $statuses;
        $this->warehouseIds = $warehouseIds;
    }

        /**
     *
     * @return array
     */
    public function toArray(): array
    {
        return array_filter([
            'cutoff_from' => $this->cutoffFrom,
            'cutoff_to' => $this->cutoffTo,
            'delivering_date_from' => $this->deliveringDateFrom,
            'delivering_date_to' => $this->deliveringDateTo,
            'delivery_method_ids' => $this->deliveryMethodIds,
            'last_changed_status_date' => $this->lastChangedStatusDate ? $this->lastChangedStatusDate->toArray() : null,
            'provider_ids' => $this->providerIds,
            'statuses' => $this->statuses,
            'warehouse_ids' => $this->warehouseIds,
        ], fn($v) => $v !== null);
    }
}
