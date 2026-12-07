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

    /**
     * @var DateTimeInterface|string|null
     */
    private $datetime;

    /**
     * @throws Exception
     *
     * @return DateTimeInterface|null
     */
    private function get_datetime()
    {
        $datetime = $this->datetime;

        if (!$datetime) {
            return  null;
        }

        if (!$datetime instanceof DateTimeInterface) {
            $this->datetime = $datetime = new \DateTime($datetime);
        }

        return $datetime;
    }

    /**
     * @param DateTimeInterface|string|null $datetime
     *
     * @return void
     */
    private function set_datetime($datetime): void
    {
        $this->datetime = $datetime;
    }
}
