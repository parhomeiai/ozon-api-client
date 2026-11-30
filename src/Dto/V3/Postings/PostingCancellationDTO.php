<?php

namespace Escorp\OzonApiClient\Dto\V3\Postings;

/**
 * Информация об отмене
 */
class PostingCancellationDTO
{

    /**
     * true, если отмена влияет на рейтинг продавца.
     * @var bool|null
     */
    public ?bool $affect_cancellation_rating;

    /**
     * Причина отмены.
     * @var string|null
     */
    public ?string $cancel_reason;

    /**
     * Идентификатор причины отмены отправления
     * @var int|null
     */
    public ?int $cancel_reason_id;

    /**
     * Инициатор отмены
     * @var string|null
     */
    public ?string $cancellation_initiator;

    /**
     * Тип отмены
     * @var string|null
     */
    public ?string $cancellation_type;

    /**
     * true, если отмена произошла после сборки отправления.
     * @var bool|null
     */
    public ?bool $cancelled_after_ship;

    /**
     *
     * @param bool|null $affect_cancellation_rating
     * @param string|null $cancel_reason
     * @param int|null $cancel_reason_id
     * @param string|null $cancellation_initiator
     * @param string|null $cancellation_type
     * @param bool|null $cancelled_after_ship
     */
    function __construct(?bool $affect_cancellation_rating, ?string $cancel_reason, ?int $cancel_reason_id, ?string $cancellation_initiator, ?string $cancellation_type, ?bool $cancelled_after_ship) {
        $this->affect_cancellation_rating = $affect_cancellation_rating;
        $this->cancel_reason = $cancel_reason;
        $this->cancel_reason_id = $cancel_reason_id;
        $this->cancellation_initiator = $cancellation_initiator;
        $this->cancellation_type = $cancellation_type;
        $this->cancelled_after_ship = $cancelled_after_ship;
    }

    /**
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['affect_cancellation_rating'] ?? null,
            $data['cancel_reason'] ?? null,
            $data['cancel_reason_id'] ?? null,
            $data['cancellation_initiator'] ?? null,
            $data['cancellation_type'] ?? null,
            $data['cancelled_after_ship'] ?? null
        );
    }



}
