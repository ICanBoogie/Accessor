<?php

namespace Test\ICanBoogie\Accessor\SerializableTraitTest;

use ICanBoogie\Accessor\AccessorTrait;
use ICanBoogie\Accessor\HasAccessor;
use ICanBoogie\Accessor\SerializableTrait;

/**
 * @property \DateTime $datetime
 */
class DateTimeProperty implements HasAccessor
{
    use AccessorTrait;
    use SerializableTrait;

    private \DateTime|string|null $datetime = null;

    protected function set_datetime(\DateTime|string|null $datetime): void
    {
        $this->datetime = $datetime;
    }

    protected function get_datetime(): \DateTime
    {
        $datetime = $this->datetime;

        if ($datetime instanceof \DateTime) {
            return $datetime;
        }

        return $this->datetime = $datetime === null ? new \DateTime('0000-00-00') : new \DateTime($datetime);
    }
}
