<?php

namespace Hubleto\App\Custom\ipInfoTest\Controllers;

class Home extends \Hubleto\Erp\Controller
{

  public function getBreadcrumbs(): array
  {
    return array_merge(parent::getBreadcrumbs(), [
      [ 'url' => 'ipinfotest', 'content' => 'ipInfoTest' ],
    ]);
  }

  public function prepareView(): void
  {
    parent::prepareView();
    $this->viewParams['now'] = date('Y-m-d H:i:s');

    // Load recent saved IPs to display in the view
    $mIp = $this->getModel(\Hubleto\App\Custom\ipInfoTest\Models\IpInfo::class);
    $ips = [];
    if (isset($mIp->record) && $mIp->record !== null) {
      // Use the record manager's prepared query so virtual/lookups are handled correctly
      $query = $mIp->record->prepareReadQuery();
      $ips = $query->orderBy('created_at', 'desc')->limit(50)->get()->toArray();
    }
    $this->viewParams['savedIps'] = $ips;

    $this->setView('@Hubleto:App:Custom:ipInfoTest/Home.twig');
  }

}