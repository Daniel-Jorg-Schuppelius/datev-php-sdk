<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : DataExchangeClearedType.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Enums\Online;

/**
 * Filter der offenen Posten nach Ausgleichsstand (isClearedType).
 */
enum DataExchangeClearedType: string {
    case OpenItem = 'OPEN_ITEM';
    case All = 'ALL';
}
