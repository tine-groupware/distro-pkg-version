<?php declare(strict_types=1);

namespace DistroPkgVer;

interface CmpInterface
{
    public function __construct(string $version);
    public static function compare(self|string $a, self|string $b): int;
    public function cmp(self|string $b): int;
}
