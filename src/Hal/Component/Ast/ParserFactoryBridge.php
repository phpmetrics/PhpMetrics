<?php

namespace Hal\Component\Ast;

/**
 * This class exists for retro compatibility between nikic/php-parser v3, v4 et v5
 *
 * Only branch 5 parses modern syntax: it is the one that knows about PHP 8.5
 * (pipe operator, `clone` with arguments) and PHP 8.6 (partial function
 * application). composer.json therefore floors it at ^5.9, the first release
 * shipping both. Branches 3 and 4 stay accepted because they are the only ones
 * installable on a PHP 5.6 or 7.0 host (#551); on such a host the newest
 * syntax does not parse, which is the assumed trade-off.
 *
 * createForNewestSupportedVersion() asks for the newest version the installed
 * library supports, not the newest version that exists. Bumping the floor is
 * what moves that target forward.
 */
class ParserFactoryBridge
{
    public function create($kind = null)
    {
        if (!method_exists('PhpParser\ParserFactory', 'createForNewestSupportedVersion')) {
            if(null === $kind) {
                $kind = \PhpParser\ParserFactory::PREFER_PHP7;
            }
            return (new \PhpParser\ParserFactory())->create($kind);
        }

        if ($kind !== null) {
            return (new \PhpParser\ParserFactory())->createForVersion($kind);
        }

        return (new \PhpParser\ParserFactory())->createForNewestSupportedVersion();
    }
}
