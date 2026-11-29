<?php

namespace Sunnysideup\EcommerceAdvanceRetailConnector\Extensions;

use SilverStripe\Core\Extension;
use SilverStripe\Forms\FieldList;

/**
 * Class \Sunnysideup\EcommerceAdvanceRetailConnector\Extensions\OrderExtension
 *
 * @property \Sunnysideup\Ecommerce\Model\Order|OrderExtension $owner
 * @property int $AdvanceRetailOrderID
 */
class OrderExtension extends Extension
{
    private static $db = [
        'AdvanceRetailOrderID' => 'Int',
    ];

    private static $indexes = [
        'AdvanceRetailOrderID' => true,
    ];

    public function updateCMSFields(FieldList $fields)
    {
        $fields->removeByName('AdvanceRetailOrderID');
    }
}
