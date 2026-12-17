<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : SmartTransferColumnDataType.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Enums\Online;

/**
 * Datentyp einer Spalte beim Upload dynamischer Daten (transformation.setColumnDataTypes).
 */
enum SmartTransferColumnDataType: string {
    case String = 'String';
    case Bool = 'Bool';
    case Int = 'Int';
    case Decimal = 'Decimal';
    case DateTime = 'DateTime';
}
