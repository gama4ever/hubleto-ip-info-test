<?php

namespace Hubleto\App\Custom\ipInfoTest;

class Calendar extends \Hubleto\App\Community\Calendar\Calendar {

  public array $calendarConfig = [
    "title" => "ipInfoTest",
    "addNewActivityButtonText" => "Add new activity linked to ipInfoTest",
    "icon" => "fas fa-calendar",
    "formComponent" => "ipInfoTestFormActivity"
  ];

  public function loadEvent(int $id): array
  {
    // Implement your functionality for loading single calendar event.
    return [];
  }

  public function loadEvents(string $dateStart, string $dateEnd, array $filter = [], $idUser = 0): array
  {
    // Implement your functionality for loading multiple calendar events.
    return [];
  }

}