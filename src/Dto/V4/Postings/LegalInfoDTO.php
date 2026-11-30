<?php

namespace Escorp\OzonApiClient\Dto\V4\Postings;

/**
 * Юридическая информация о покупателе
 */
class LegalInfoDTO
{

    /**
     * Название компании.
     * @var string|null
     */
    public ?string $company_name;

    /**
     * ИНН
     * @var string|null
     */
    public ?string $inn;

    /**
     * КПП
     * @var string|null
     */
    public ?string $kpp;

    /**
     *
     * @param string|null $company_name
     * @param string|null $inn
     * @param string|null $kpp
     */
    function __construct(?string $company_name, ?string $inn, ?string $kpp) {
        $this->company_name = $company_name;
        $this->inn = $inn;
        $this->kpp = $kpp;
    }

    /**
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['company_name'] ?? null,
            $data['inn'] ?? null,
            $data['kpp'] ?? null
        );
    }

}
