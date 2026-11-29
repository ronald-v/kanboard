<?php

namespace Kanboard\Model;

use Kanboard\Core\Base;
use PDO;
use PDOException;
use Throwable;

abstract class ProjectDailyMetricModel extends Base
{
    public static function isDeadlock(PDOException $error)
    {
        return (string) $error->getCode() === '40001' || (int) ($error->errorInfo[1] ?? 0) === 1213;
    }

    protected function updateProjectMetrics($projectId, callable $update)
    {
        $connection = $this->db->getConnection();
        $mysql = $connection->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql';
        $ownsTransaction = ! $connection->inTransaction();

        for ($attempt = 1; ; $attempt++) {
            try {
                if ($ownsTransaction) {
                    $connection->beginTransaction();
                }
                if ($mysql) {
                    // Serialize calculations for this project before reading its totals.
                    $lock = $connection->prepare('SELECT id FROM projects WHERE id = ? FOR UPDATE');
                    $lock->execute(array($projectId));
                    $lock->closeCursor();
                }
                $update($mysql ? $connection : null);
                if ($ownsTransaction) {
                    $connection->commit();
                }
                return true;
            } catch (Throwable $error) {
                if ($ownsTransaction && $connection->inTransaction()) {
                    $connection->rollBack();
                }
                if (! $mysql || ! $ownsTransaction || $attempt >= 3 || ! $error instanceof PDOException || ! self::isDeadlock($error)) {
                    throw $error;
                }
                usleep($attempt * 30000);
            }
        }
    }
}
