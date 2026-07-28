<?php declare(strict_types=1);

namespace DistroPkgVer;

use TypeError;
use ValueError;

/**
 * source: https://www.debian.org/doc/debian-policy/ch-controlfields.html#version
 * ubuntu should work too:
 * https://ubuntu.com/project/docs/how-ubuntu-is-made/concepts/version-strings/
 */

class Debian implements CmpInterface
{
    use CompareTrait;

    protected int $epoche = 0;
    protected string $upstream;
    protected string $revision = '0';

    public function __construct(string $version)
    {
        $orgVersion = $version;
        if (str_contains($version, ':')) {
            [$epoche, $version] = explode(':', $version);
            if (!preg_match('/^\d+$/', $epoche)) {
                throw new ValueError($orgVersion . ' is not a valid debian package version string');
            }
            $this->epoche = intval($epoche);
        }
        if (($pos = strrpos($version, '-')) !== false) {
            if (0 === $pos || $pos >= strlen($version) - 1) {
                throw new ValueError($orgVersion . ' is not a valid debian package version string');
            }
            $this->upstream = substr($version, 0, $pos);
            $this->revision = substr($version, $pos + 1);

            if (!preg_match('/^[A-Za-z0-9.+\-~]+$/', $this->upstream) ||
                    !preg_match('/^[A-Za-z0-9.+~]+$/', $this->revision)) {
                throw new ValueError($orgVersion . ' is not a valid debian package version string');
            }
        } else {
            $this->upstream = $version;
            if (!preg_match('/^[A-Za-z0-9.+~]+$/', $this->upstream)) {
                throw new ValueError($orgVersion . ' is not a valid debian package version string');
            }
        }
    }

    public function cmp(CmpInterface|string $b): int
    {
        if (is_string($b)) {
            $b = new self($b);
        }
        if (!$b instanceof self) {
            throw new TypeError("can only compare version strings of the same distribution");
        }

        if ($this->epoche < $b->epoche) {
            return -1;
        }
        if ($this->epoche > $b->epoche) {
            return 1;
        }

        /** @var callable(array, array): int $walkCharacters */
        $walkCharacters = null;
        $walkNumericals = function(array $a, array $b) use(&$walkCharacters): int {
            $aa = $this->extractIntFromStringArray($a);
            $bb = $this->extractIntFromStringArray($b);

            if ($aa === $bb) {
                return $walkCharacters($a, $b);
            } elseif ($aa < $bb) {
                return -1;
            }
            return 1;
        };

        $walkCharacters = function(array $a, array $b) use(&$walkCharacters, $walkNumericals): int {
            if (is_numeric($aa = $a[0] ?? null)) {
                $aa = null;
            } else {
                array_shift($a);
            }
            if (is_numeric($bb = $b[0] ?? null)) {
                $bb = null;
            } else {
                array_shift($b);
            }

            if ($aa === $bb) {
                if (null === $aa && null === $bb) {
                    if (!empty($a) || !empty($b)) {
                        return $walkNumericals($a, $b);
                    }
                    return 0;
                }
                return $walkCharacters($a, $b);
            }

            if ('~' === $aa) {
                return -1;
            }
            if ('~' === $bb) {
                return 1;
            }
            if (null === $aa) {
                return -1;
            }
            if (null === $bb) {
                return 1;
            }
            $aa = ord($aa);
            $bb = ord($bb);
            if ($aa < 65) $aa += 1000;
            if ($bb < 65) $bb += 1000;
            return $aa < $bb ? -1 : 1;
        };

        if (0 === ($result = $walkCharacters(str_split($this->upstream), str_split($b->upstream)))) {
            $result = $walkCharacters(str_split($this->revision), str_split($b->revision));
        }

        return $result;
    }

    protected function extractIntFromStringArray(array &$a): int
    {
        $result = 0;
        for ($i = 0; $i < count($a); ++$i) {
            if (is_numeric($a[$i])) {
                $result *= 10;
                $result += $a[$i];
            } else {
                break;
            }
        }
        $a = array_slice($a, $i);

        return $result;
    }
}
