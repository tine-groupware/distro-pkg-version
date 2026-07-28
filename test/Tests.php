<?php declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use PHPUnit\Framework\TestCase;

final class Tests extends TestCase
{
    public function testDebian(): void
    {
        $this->assertSame(-1, \DistroPkgVer\Debian::compare('1', '1:1'));
        $this->assertSame(0, \DistroPkgVer\Debian::compare('1:1', '1:1'));
        $this->assertSame(1, \DistroPkgVer\Debian::compare('1:1', '1'));

        $this->assertSame(0, \DistroPkgVer\Debian::compare('1:1.a2.3-deb3', '1:1.a2.3-deb3'));

        $this->assertSame(-1, \DistroPkgVer\Debian::compare('1.4-5', '1.4-5+deb10u1'));
        $this->assertSame(-1, \DistroPkgVer\Debian::compare('2.3-3', '2.3+really2.2-1'));

        $this->assertSame(-1, \DistroPkgVer\Debian::compare('1~~', '1~~a'));
        $this->assertSame(-1, \DistroPkgVer\Debian::compare('1~~a', '1~'));
        $this->assertSame(-1, \DistroPkgVer\Debian::compare('1~', '1'));
        $this->assertSame(-1, \DistroPkgVer\Debian::compare('1', '1a'));

        $this->assertSame(0, \DistroPkgVer\Debian::compare('1.4-0', '1.4'));

        $this->assertSame(1, \DistroPkgVer\Debian::compare('2.2.4-1ubuntu1.6+esm2', '2.2.4-1ubuntu1.6'));
    }
}