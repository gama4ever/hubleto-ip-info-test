<?php

namespace Hubleto\App\Custom\ipInfoTest;

class Loader extends \Hubleto\Framework\App
{

  // Uncomment following if you want a button for app's settings
  // to be rendered next in sidebar, right next to your app's button.
  // public bool $hasCustomSettings = true;

  // init
  public function init(): void
  {
    parent::init();

    // Add app routes.
    // By default, each app should have a welcome dashboard.
    // If your app will have own settings panel, it should be under the `settings/your-app` slug.
    $this->router()->get([
      '/^ipinfotest\/?$/' => Controllers\Home::class,
      '/^ipinfotest\/api\/ip-info\/?$/' => Controllers\Api\GetIpInfo::class,
      '/^ipinfotest\/api\/save-ip\/?$/' => Controllers\Api\SaveIp::class,
      '/^ipinfotest\/api\/stats\/?$/' => Controllers\Api\Stats::class,
      '/^settings\/ipinfotest\/?$/' => Controllers\Settings::class,
    ]);

    // DO NOT DELETE FOLLOWING LINE, OR `php hubleto` WILL NOT GENERATE CODE HERE
    //@hubleto-cli:routes

    // Add placeholder for custom settings.
    // This will be displayed in the Settings app, under the "All settings" card.
    $settingsApp = $this->appManager()->getApp(\Hubleto\App\Community\Settings\Loader::class);
    $settingsApp->addSetting($this, [
      'title' => 'ipInfoTest', // or $this->translate('ipInfoTest')
      'icon' => 'fas fa-table',
      'url' => 'settings/ipinfotest',
    ]);

    // Uncomment following if your app will provide own calendar.
    // /** @var \Hubleto\App\Community\Calendar\Manager $calendarManager */
    // $calendarManager = $this->getService(\Hubleto\App\Community\Calendar\Manager::class);
    // $calendarManager->addCalendar(
    //   $this, // reference to this app
    //   'ipInfoTest-calendar', // UID of your app's calendar. Will be referenced as "source" when fetching app's events.
    //   '#008000', // your app's calendar color
    //   Calendar::class // your app's Calendar class
    // );

    // Uncomment following to configure your app's menu.
    // $appMenu = $this->getService(\Hubleto\App\Community\Desktop\AppMenuManager::class);
    // $appMenu->addItem($this, 'ipinfotest/item-1', $this->translate('Item 1'), 'fas fa-table');
    // $appMenu->addItem($this, 'ipinfotest/item-2', $this->translate('Item 2'), 'fas fa-list');
  }

  // installTables
  public function installTables(int $round): void
  {
    if ($round == 1) {
      // install your models here
      // Example: $this->getModel(Models\Contact::class)->dropTableIfExists()->install();

      // DO NOT DELETE FOLLOWING LINE, OR `php hubleto` WILL NOT GENERATE CODE HERE
      //@hubleto-cli:install-tables
      $this->getModel(Models\IpInfo::class)->dropTableIfExists()->install();
    }
    if ($round == 2) {
      // do something in the 2nd round, if required
    }
    if ($round == 3) {
      // do something in the 3rd round, if required
    }
  }

  // generateDemoData
  public function generateDemoData(): void
  {
    // Create any demo data to promote your app.
  }

}