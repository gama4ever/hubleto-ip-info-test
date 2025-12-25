<?php

namespace Hubleto\App\Custom\ipInfoTest\Models;

use \Hubleto\Framework\Db\Column\Boolean;
use \Hubleto\Framework\Db\Column\Color;
use \Hubleto\Framework\Db\Column\Decimal;
use \Hubleto\Framework\Db\Column\Date;
use \Hubleto\Framework\Db\Column\DateTime;
use \Hubleto\Framework\Db\Column\File;
use \Hubleto\Framework\Db\Column\Image;
use \Hubleto\Framework\Db\Column\Integer;
use \Hubleto\Framework\Db\Column\Json;
use \Hubleto\Framework\Db\Column\Lookup;
use \Hubleto\Framework\Db\Column\Password;
use \Hubleto\Framework\Db\Column\Text;
use \Hubleto\Framework\Db\Column\Varchar;

use \Hubleto\App\Community\Auth\Models\User;

class IpInfo extends \Hubleto\Framework\Model
{


  // Name of the SQL table for this model
  public string $table = 'ipinfos';

  // Model's record manager class.
  // For more details see https://developer.hubleto.com/v0/docs/models/record-manager
  public string $recordManagerClass = RecordManagers\IpInfo::class;

  public ?string $lookupSqlValue = 'concat("IpInfo #", {%TABLE%}.id)';
  public ?string $lookupUrlDetail = 'ip-infos/{%ID%}';

  // Definition of model's relations.
  // For more details see https://developer.hubleto.com/v0/docs/models/relations
  // public array $relations = [
  //   'OWNER' => [self::BELONGS_TO, User::class, 'id_owner', 'id'],
  //   'MANAGER' => [self::BELONGS_TO, User::class, 'id_manager', 'id'],
  // ];

  /**
   * Returns description of the columns in this model.
   * For more details see https://developer.hubleto.com/v0/docs/models/description-api
   *
   * @return array
   * 
   */
  public function describeColumns(): array
  {
    return array_merge(parent::describeColumns(), [
      'ip' => (new Varchar($this, 'IP'))->setByteSize(45)->setDefaultVisible(),
      'country' => (new Varchar($this, 'Country'))->setByteSize(100),
      'city' => (new Varchar($this, 'City'))->setByteSize(100),
      'isp' => (new Varchar($this, 'ISP'))->setByteSize(150),
      'timezone' => (new Varchar($this, 'Timezone'))->setByteSize(50),
      'created_at' => (new DateTime($this, 'Created At'))->setReadonly(),
    ]);
  }

  /**
   * Returns description of the table showing data from this model.
   * For more details see https://developer.hubleto.com/v0/docs/models/description-api
   *
   * @return \Hubleto\Framework\Description\Table
   * 
   */
  public function describeTable(): \Hubleto\Framework\Description\Table
  {
    $description = parent::describeTable();
    $description->ui['addButtonText'] = 'Add IpInfo';
    $description->show(['header', 'fulltextSearch', 'columnSearch', 'moreActionsButton']);
    $description->hide(['footer']);

    // Uncomment and modify these lines if you want to define table filter for your model
    // $description->ui['filters'] = [
    //   'fArchive' => [ 'title' => 'Archive', 'options' => [ 0 => 'Active', 1 => 'Archived' ] ],
    // ];

    return $description;
  }

  /**
   * Returns description of the form showing a data in a record of this model.
   * For more details see https://developer.hubleto.com/v0/docs/models/description-api
   *
   * @return \Hubleto\Framework\Description\Table
   * 
   */
  // public function describeForm(): \Hubleto\Framework\Description\Form
  // {
  //   return parent::describeForm();
  // }

  /**
   * Callback called before the record is created.
   * For more details see https://developer.hubleto.com/v0/docs/models/callbacks
   *
   * @param array $record
   * 
   * @return array
   * 
   */
  // public function onBeforeCreate(array $record): array
  // {
  //   return parent::onBeforeCreate($record);
  // }

  /**
   * Callback called after the record is created.
   * For more details see https://developer.hubleto.com/v0/docs/models/callbacks
   *
   * @param array $record
   * 
   * @return array
   * 
   */
  // public function onAfterCreate(array $savedRecord): array
  // {
  //   return parent::onAfterCreate($savedRecord);
  // }

  /**
   * Callback called before the record is updated.
   * For more details see https://developer.hubleto.com/v0/docs/models/callbacks
   *
   * @param array $record
   * 
   * @return array
   * 
   */
  // public function onBeforeUpdate(array $record): array
  // {
  //   return parent::onBeforeUpdate($record);
  // }

  /**
   * Callback called after the record is updated.
   * For more details see https://developer.hubleto.com/v0/docs/models/callbacks
   *
   * @param array $record
   * 
   * @return array
   * 
   */
  // public function onAfterUpdate(array $originalRecord, array $savedRecord): array
  // {
  //   return parent::onAfterUpdate($originalRecord, $savedRecord);
  // }

}
