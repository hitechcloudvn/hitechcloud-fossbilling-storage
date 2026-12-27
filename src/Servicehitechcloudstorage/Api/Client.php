<?php

declare(strict_types=1);

namespace Box\Mod\Servicehitechcloudstorage\Api;

require_once dirname(__DIR__) . '/vendor/autoload.php';

/** Client API: client/servicehitechcloudstorage/<method>. */
class Client extends \FOSSBilling\Api\AbstractApi
{
    use \HiTechCloud\FOSSBilling\ClientApiTrait;
}
