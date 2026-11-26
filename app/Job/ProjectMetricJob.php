<?php

namespace Kanboard\Job;

use Kanboard\Model\ProjectDailyMetricModel;
use PDOException;

/**
 * Class ProjectMetricJob
 *
 * @package Kanboard\Job
 * @author  Frederic Guillot
 */
class ProjectMetricJob extends BaseJob
{
    /**
     * Set job parameters
     *
     * @access public
     * @param  integer $projectId
     * @return $this
     */
    public function withParams($projectId)
    {
        $this->jobParams = array($projectId);
        return $this;
    }

    /**
     * Execute job
     *
     * @access public
     * @param  integer $projectId
     */
    public function execute($projectId)
    {
        $this->logger->debug(__METHOD__.' Run project metrics calculation');
        $now = date('Y-m-d');

        $inTransaction = $this->db->getConnection()->inTransaction();
        try {
            $this->projectDailyColumnStatsModel->updateTotals($projectId, $now);
            $this->projectDailyStatsModel->updateTotals($projectId, $now);
        } catch (PDOException $error) {
            if ($inTransaction || ! ProjectDailyMetricModel::isDeadlock($error)) {
                throw $error;
            }
            // The daily cron job recalculates metrics. The task has already been saved.
            $this->logger->error('Project metrics deferred after a database deadlock for project '.(int) $projectId);
        }
    }
}
