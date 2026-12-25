<?php
/*
 * Created on   : Fri Dec 25 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : PayloadInterface.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Contracts\Interfaces;

/**
 * Entity, die weiß, welche ihrer Eingaben sie nicht übernehmen konnte.
 */
interface PayloadInterface {
    /**
     * Gründe, die Entity nicht zu senden: nicht übernommene Werte, unbekannte Felder und
     * Verstöße gegen dokumentierte Grenzen, auch aus verschachtelten Objekten und Listen.
     *
     * @param bool $withUnknownFields false lässt unbekannte Felder aus; sie sind nur in einer
     *                                Eingabe des Aufrufers ein Fehler, nicht in einer Antwort.
     * @return array<string, string> Feldpfad => Grund
     */
    public function getPayloadErrors(bool $withUnknownFields = true): array;
}
