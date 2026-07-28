<?php declare(strict_types=1);

namespace DistroPkgVer;

use TypeError;

trait CompareTrait
{
    public static function compare(CmpInterface|string $a, CmpInterface|string $b): int
    {
        if (is_string($a)) {
            $a = new static($a);
        }
        if (static::class !== get_class($a)) {
            throw new TypeError("can only compare version strings of the same distribution");
        }
        return $a->cmp($b);
    }
}
