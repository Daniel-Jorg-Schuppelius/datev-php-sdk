<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : SmartTransferProcessingType.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Enums\Online;

/**
 * Verarbeitung dynamischer Daten beim Upload (configuration.processingType).
 */
enum SmartTransferProcessingType: string {
    case Delete = 'Delete';
    case Update = 'Update';
}
