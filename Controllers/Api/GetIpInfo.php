<?php

namespace Hubleto\App\Custom\ipInfoTest\Controllers\Api;

use Hubleto\Erp\Controllers\ApiController;

class GetIpInfo extends ApiController
{
    public function response(): array
    {
        $ip = $this->router()->urlParamAsString('ip');
        if (!$ip || !filter_var($ip, FILTER_VALIDATE_IP)) {
            throw new \Exception('Invalid IP address');
        }

        $info = $this->fetchIpInfo($ip);
        return ['status' => 'ok', 'data' => $info];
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
            if ($data === false) {
                continue;
            }

            $json = json_decode($data, true);
            if ($json === null) {
                continue;
            }

            // ip-api specific check
            if (str_starts_with($p, 'http://ip-api.com') && isset($json['status']) && $json['status'] !== 'success') {
                continue;
            }

            // Normalize output and map provider-specific fields to common keys
            if (isset($json['query']) || isset($json['ip'])) {
                $ipAddr = $json['query'] ?? ($json['ip'] ?? $ip);

                // Guard: if provider returned data for a different IP, skip it and try next provider
                if ($ipAddr !== $ip) {
                    // ignore this provider response - it appears to return info about a different host
                    continue;
                }

                $country = $json['country'] ?? ($json['country_name'] ?? null);
                $city = $json['city'] ?? ($json['city_name'] ?? null);
                $isp = $json['isp'] ?? ($json['isp'] ?? null);
                $timezone = $json['timezone'] ?? null;

                $continent = $json['continent'] ?? ($json['continent_name'] ?? null);
                $region = $json['regionName'] ?? $json['region'] ?? ($json['region_name'] ?? null);
                $currency = $json['currency'] ?? ($json['currency_code'] ?? null);
                $organization = $json['org'] ?? ($json['organization'] ?? null);
                $asn = $json['as'] ?? ($json['asn'] ?? null);

                $lat = isset($json['lat']) ? $json['lat'] : ($json['latitude'] ?? null);
                $lon = isset($json['lon']) ? $json['lon'] : ($json['longitude'] ?? null);

                $mobile = null;
                if (isset($json['mobile']))
                    $mobile = (bool) $json['mobile'];
                if (isset($json['is_mobile']))
                    $mobile = (bool) $json['is_mobile'];

                $proxy = null;
                if (isset($json['proxy']))
                    $proxy = (bool) $json['proxy'];

                return [
                    'ip' => $ipAddr,
                    'country' => $country,
                    'city' => $city,
                    'isp' => $isp,
                    'timezone' => $timezone,
                    'continent' => $continent,
                    'region' => $region,
                    'currency' => $currency,
                    'organization' => $organization,
                    'asn' => $asn,
                    'lat' => $lat,
                    'lon' => $lon,
                    'mobile' => $mobile,
                    'proxy' => $proxy,
                    'raw' => $json,
                ];
            }
        }

        throw new \Exception('Failed to fetch IP info from remote API (all providers)');
    }
}
