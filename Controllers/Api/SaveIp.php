<?php

namespace Hubleto\App\Custom\ipInfoTest\Controllers\Api;

use Hubleto\Erp\Controllers\ApiController;

class SaveIp extends ApiController
{
    public function response(): array
    {
        $ip = $this->router()->urlParamAsString('ip');
        if (!$ip || !filter_var($ip, FILTER_VALIDATE_IP)) {
            throw new \Exception('Invalid IP address');
        }

        // Fetch and normalize IP info (try multiple providers)
        $json = $this->fetchIpInfo($ip);


        $m = $this->getModel(\Hubleto\App\Custom\ipInfoTest\Models\IpInfo::class);

        $record = [
            'ip' => $ip,
            'country' => $json['country'] ?? null,
            'city' => $json['city'] ?? null,
            'isp' => $json['isp'] ?? null,
            'timezone' => $json['timezone'] ?? null,
            'created_at' => date('Y-m-d H:i:s'),
        ];

        // Check for existing IP to avoid duplicates
        if (isset($m->record) && $m->record !== null) {
            $existing = $m->record->newQuery()->where('ip', $ip)->first();
            if ($existing) {
                return ['status' => 'exists', 'message' => 'IP already saved', 'saved' => $existing->toArray()];
            }

            $m->record->newQuery()->insert($record);
        } else {
            // fallback: check via DB (PDO)
            $table = $m->getFullTableSqlName();
            $found = $this->db()->fetchFirst("select * from `{$table}` where `ip` = ? limit 1", [$ip]);
            if ($found) {
                return ['status' => 'exists', 'message' => 'IP already saved', 'saved' => $found];
            }

            // fallback: use DB helper (PDO) - build parametrized INSERT
            $cols = array_keys($record);
            $placeholders = implode(',', array_fill(0, count($cols), '?'));
            $quotedCols = '`' . implode('`,`', $cols) . '`';
            $query = "INSERT INTO `{$table}` ({$quotedCols}) VALUES ({$placeholders})";
            $this->db()->execute($query, array_values($record));
        }

        return ['status' => 'ok', 'saved' => $record];
    }

    private function fetchIpInfo(string $ip): array
    {
        $providers = [
            'https://api.techniknews.net/ipgeo?ip=%s',
            'http://ip-api.com/json/%s',
        ];

        $opts = ['http' => ['timeout' => 6, 'header' => "User-Agent: Hubleto/1.0\r\n"]];

        foreach ($providers as $p) {
            $url = sprintf($p, urlencode($ip));
            $context = stream_context_create($opts);
            $data = @file_get_contents($url, false, $context);
            if ($data === false)
                continue;

            $json = json_decode($data, true);
            if ($json === null)
                continue;

            if (str_starts_with($p, 'http://ip-api.com') && isset($json['status']) && $json['status'] !== 'success')
                continue;

            if (isset($json['query']) || isset($json['ip'])) {
                $ipAddr = $json['query'] ?? ($json['ip'] ?? $ip);
                if ($ipAddr !== $ip) {
                    // provider returned info for a different IP (possibly blocked or proxied). skip.
                    continue;
                }
                return [
                    'ip' => $ipAddr,
                    'country' => $json['country'] ?? null,
                    'city' => $json['city'] ?? null,
                    'isp' => $json['isp'] ?? null,
                    'timezone' => $json['timezone'] ?? null,
                    'raw' => $json,
                ];
            }
        }

        throw new \Exception('Failed to fetch IP info from remote API (all providers)');
    }
}
