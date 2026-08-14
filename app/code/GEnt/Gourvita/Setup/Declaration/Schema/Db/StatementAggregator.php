<?php
/**
 * Magento hängt alle ALTER-Teile einer Tabelle in eine Query.
 * MODIFY auf TEXT plus ADD INDEX knallt unter utf8mb4 mit SQLSTATE 1071.
 * Diese Klasse führt MODIFY COLUMN und INDEX-Änderungen getrennt aus.
 */
namespace GEnt\Gourvita\Setup\Declaration\Schema\Db;

use Magento\Framework\Setup\Declaration\Schema\Db\ReferenceStatement;
use Magento\Framework\Setup\Declaration\Schema\Db\Statement;
use Magento\Framework\Setup\Declaration\Schema\Db\StatementAggregator as MagentoStatementAggregator;

class StatementAggregator extends MagentoStatementAggregator
{
    /**
     * @var array
     */
    private $statementsBank = [];

    /**
     * @param Statement $bankStatement
     * @param Statement $statement
     * @return bool
     */
    private function canDoMerge(Statement $bankStatement, Statement $statement)
    {
        if ($statement instanceof ReferenceStatement && $statement->getName() === $bankStatement->getName()) {
            return false;
        }

        if ($this->isModifyColumn($bankStatement) !== $this->isModifyColumn($statement)
            || $this->isIndexChange($bankStatement) !== $this->isIndexChange($statement)
        ) {
            return false;
        }

        return empty($bankStatement->getTriggers()) &&
            $statement->getType() === $bankStatement->getType() &&
            $statement->getTableName() === $bankStatement->getTableName() &&
            $statement->getResource() === $bankStatement->getResource();
    }

    private function isModifyColumn(Statement $statement): bool
    {
        return stripos($statement->getStatement(), 'MODIFY COLUMN') !== false;
    }

    private function isIndexChange(Statement $statement): bool
    {
        $sql = $statement->getStatement();
        return (bool) preg_match('/\b(ADD|DROP)\s+(UNIQUE\s+)?INDEX\b/i', $sql);
    }

    /**
     * @param Statement[] $statements
     */
    public function addStatements(array $statements)
    {
        foreach ($statements as $statement) {
            foreach ($this->statementsBank as $bankId => $bank) {
                foreach ($bank as $bankStatement) {
                    if (!$this->canDoMerge($bankStatement, $statement)) {
                        continue 2;
                    }
                }

                $this->statementsBank[$bankId][] = $statement;
                continue 2;
            }

            $this->statementsBank[][] = $statement;
        }
    }

    /**
     * @return Statement[]
     */
    public function getStatementsBank()
    {
        return $this->statementsBank;
    }
}
