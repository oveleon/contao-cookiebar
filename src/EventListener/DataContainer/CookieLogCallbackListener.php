<?php

declare(strict_types=1);

/*
 * This file is part of Oveleon Contao Cookiebar.
 *
 * @package     contao-cookiebar
 * @license     AGPL-3.0
 * @author      Daniele Sciannimanica <https://github.com/doishub>
 * @author      Sebastian Zoglowek    <https://github.com/zoglo>
 * @copyright   Oveleon               <https://www.oveleon.de/>
 */

namespace Oveleon\ContaoCookiebar\EventListener\DataContainer;

use Contao\CoreBundle\DependencyInjection\Attribute\AsCallback;
use Contao\DataContainer;
use Contao\StringUtil;

class CookieLogCallbackListener
{
    #[AsCallback(table: 'tl_cookie_log', target: 'list.label.label')]
    public function escapeColumns(array $row, string $label, DataContainer $dc, array $columns): array
    {
        return array_map(
            static fn ($value): string => StringUtil::specialchars((string) $value),
            $columns,
        );
    }
}
