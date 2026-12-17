<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : SmartTransferDocumentType.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Enums\Online;

/**
 * Dokumentart in DATEV SmartTransfer (TRAFFIQX®).
 */
enum SmartTransferDocumentType: string {
    case Invoice = 'Invoice';
    case CreditNote = 'CreditNote';
    case Order = 'Order';
    case DeliveryNote = 'DeliveryNote';
    case General = 'General';
    case Attachment = 'Attachment';
    case PrivateAttachment = 'PrivateAttachment';
    case Other = 'Other';
}
