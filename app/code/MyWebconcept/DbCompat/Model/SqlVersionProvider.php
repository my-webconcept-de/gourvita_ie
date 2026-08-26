<?php
/**
 * Copyright © MyWebconcept. All rights reserved.
 */
declare(strict_types=1);

namespace MyWebconcept\DbCompat\Model;

use Magento\Framework\App\ResourceConnection;
use Magento\Framework\DB\Adapter\SqlVersionProvider as CoreSqlVersionProvider;

/**
 * Meldet MariaDB 11.x gegenueber Magento als 10.6.
 *
 * Magento 2.4.5 kennt nur MariaDB 10.2-10.6 und bricht sonst in
 * SqlVersionProvider::getVersionString() mit einer ConnectionException ab.
 * Die Rueckgabe "10.6." ist bewusst gewaehlt, weil zwei Stellen im Framework
 * auf den String reagieren und beide 10.6-Verhalten brauchen:
 *
 * - Dto\Factories\Table nimmt daraus die Default-Charset. Nur "10.6." liefert
 *   utf8mb3/utf8mb3_general_ci; jeder unbekannte Wert fiele auf utf8 zurueck
 *   und wuerde neue Tabellen abweichend zum Bestand anlegen.
 * - Db\DefinitionAggregator prueft per strpos(..., "10.") auf MariaDB und
 *   normalisiert nur dann current_timestamp() zu CURRENT_TIMESTAMP. Ein "11."
 *   wuerde dort durchfallen und bei jedem setup:upgrade Schema-Diffs erzeugen.
 *
 * Entfaellt mit dem Upgrade auf Magento 2.4.8, das MariaDB 11.4 nativ kennt.
 */
class SqlVersionProvider extends CoreSqlVersionProvider
{
    private const MARIA_DB_11_PATTERN = '/^11\./';

    /**
     * @var ResourceConnection
     */
    private $resourceConnection;

    /**
     * @var string|null
     */
    private $mappedVersion;

    /**
     * @param ResourceConnection $resourceConnection
     * @param array $supportedVersionPatterns
     */
    public function __construct(
        ResourceConnection $resourceConnection,
        array $supportedVersionPatterns = []
    ) {
        parent::__construct($resourceConnection, $supportedVersionPatterns);
        $this->resourceConnection = $resourceConnection;
    }

    /**
     * @inheritdoc
     */
    public function getSqlVersion(string $resource = ResourceConnection::DEFAULT_CONNECTION): string
    {
        if ($this->mappedVersion === null) {
            $this->mappedVersion = $this->isMariaDb11($resource)
                ? self::MARIA_DB_10_6_VERSION
                : parent::getSqlVersion($resource);
        }

        return $this->mappedVersion;
    }

    /**
     * Check whether the connected server is MariaDB 11.x
     *
     * @param string $resource
     * @return bool
     */
    private function isMariaDb11(string $resource): bool
    {
        $versions = $this->resourceConnection->getConnection($resource)
            ->fetchPairs('SHOW variables LIKE "version"');
        $version = $versions['version'] ?? '';

        return stripos($version, 'mariadb') !== false
            && preg_match(self::MARIA_DB_11_PATTERN, $version) === 1;
    }
}
