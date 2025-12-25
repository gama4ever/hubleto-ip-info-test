<?php

namespace Hubleto\App\Custom\ipInfoTest\Controllers\Api;

use Hubleto\Erp\Controllers\ApiController;

class Stats extends ApiController
{
    public function response(): array
    {
        $m = $this->getModel(\Hubleto\App\Custom\ipInfoTest\Models\IpInfo::class);
        $table = $m->getFullTableSqlName();

        // Group by timezone, treat NULL/empty as 'Unknown'
        $rows = $this->db()->fetchAll(
            "SELECT COALESCE(NULLIF(timezone, ''), 'Unknown') AS timezone, COUNT(*) as cnt FROM `{$table}` GROUP BY timezone ORDER BY cnt DESC"
        );

        return [
            'status' => 'ok',
            'data' => $rows,
        ];
    }
}
