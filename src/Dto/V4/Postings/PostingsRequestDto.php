<?php

namespace Escorp\OzonApiClient\Dto\V4\Postings;

/**
 * Запрос заказов
 */
class PostingsRequestDto
{
    /**
     * Указатель для выборки следующих данных.
     * @var string|null
     */
    public ?string $cursor = null;

    /**
     * Фильтр запроса.
     * @var PostingsListFilter
     */
    public PostingsListFilter $filter;

    /**
     * Количество значений в ответе.
     * @var int
     */
    public int $limit = 100;

    /**
     * Направление сортировки
     * @var string
     */
    public string $sortDir = 'ASC';

    /**
     * true, чтобы включить транслитерацию адреса из кириллицы в латиницу.
     * @var bool|null
     */
    public ?bool $translit;

    /**
     * Дополнительные поля, которые нужно добавить в ответ.
     * @var PostingsRequestWithDto|null
     */
    public ?PostingsRequestWithDto $with;

    /**
     *
     * @param PostingsListFilter $filter
     * @param string|null $cursor
     * @param int $limit
     * @param string $sortDir
     * @param bool|null $translit
     * @param PostingsRequestWithDto|null $with
     */
    function __construct(PostingsListFilter $filter, ?string $cursor = null, int $limit = 100, string $sortDir = 'ASC', ?bool $translit = null, ?PostingsRequestWithDto $with = null) {
        $this->cursor = $cursor;
        $this->filter = $filter;
        $this->limit = $limit;
        $this->sortDir = $sortDir;
        $this->translit = $translit;
        $this->with = $with;
    }

            /**
     *
     * @return array
     */
    public function toArray(): array
    {
        return array_filter([
            'cursor' => $this->cursor,
            'filter' => $this->filter ? $this->filter->toArray() : null,
            'limit' => $this->limit,
            'sort_dir' => $this->sortDir,
            'translit' => $this->translit,
            'with' => $this->with ? $this->with->toArray() : null,
        ], fn($v) => $v !== null);
    }
}
