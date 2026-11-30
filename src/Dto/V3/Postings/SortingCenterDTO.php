<?php

namespace Escorp\OzonApiClient\Dto\V3\Postings;

/**
 * Информация о сортировочном центре, в который нужно привезти отправление. Для integration_type_flow = hybrid_3pl_tracking. Если значение null, информацию получить не удалось
 */
class SortingCenterDTO
{
    /**
     * Код сортировочного центра
     * @var string|null
     */
    public ?string $code;

    /**
     * Название сортировочного центра
     * @var string|null
     */
    public ?string $name;

    /**
     *
     * @param string|null $code
     * @param string|null $name
     */
    function __construct(?string $code, ?string $name) {
        $this->code = $code;
        $this->name = $name;
    }

    /**
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['code'] ?? null,
            $data['name'] ?? null
        );
    }

}
