<?php

namespace Test\ICanBoogie\Accessor\AccessorTraitTest;

use DateTimeInterface;
use Exception;
use ICanBoogie\Accessor\AccessorTrait;
use ICanBoogie\Accessor\HasAccessor;

/**
 * @property DateTimeInterface|string|null $datetime
 */
final class TypeControl implements HasAccessor
{
    /**
     * @uses get_datetime
     * @uses set_datetime
     */
    use AccessorTrait;

    private DateTimeInterface|string|null $datetime;

    /**
     * @throws Exception
     */
    private function get_datetime(): ?DateTimeInterface
    {
        $datetime = $this->datetime ?? null;

        if ($datetime === null) {
            return null;
        }

        if (!$datetime instanceof DateTimeInterface) {
            $this->datetime = $datetime = new \DateTime($datetime);
        }

        return $datetime;
    }

    private function set_datetime(mixed $datetime): void
    {
        $this->datetime = $datetime;
    }
}
