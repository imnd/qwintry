<?php
namespace app\components;

use yii\i18n\Formatter as BaseFormatter;
use yii\helpers\Html;
use app\helpers\UnitsHelper;

class Formatter extends BaseFormatter
{
    public function asIncoming($incoming)
    {
        return Html::a($incoming->id, ['incoming/view', 'id' => $incoming->id]) . " / {$incoming->shop} / " . $this->asWeight($incoming->weight);
    }

    public function asWeight($weight)
    {
        return UnitsHelper::toLb($weight) . 'lb (' . UnitsHelper::toKg($weight) . 'kg)';
    }

    public function asAddress($addr)
    {
        $out = "{$addr->firstName} {$addr->lastName} {$addr->line1}";
        if (!empty($addr->line2)) {
            $out .= " {$addr->line2}";
        }

        $out .= " {$addr->city}, {$addr->state}, {$addr->country} {$addr->zip}";

        return $out;
    }

    public function asStickerShippingMethod($method)
    {
        if ($method == 'priority') {
            return 'USPS PRIORIY MAIL INTL';
        } else if ($method == 'express') {
            return 'USPS EXPRESS MAIL INTL';
        } else if ($method == 'spsr' || $method == 'qwair') {
            return '';
        } else {
            return "no label for $method";
        }
    }

    public function asTransactionAmount($amount)
    {
        return '<span class="' . ($amount > 0 ? 'text-success' : 'text-danger') . '">$' . "$amount</span>";
    }

    public function asWarehouseAddress($user, $hub_id = null)
    {
        $name = "{$user->first_name} {$user->last_name}";
        $line1 = '825 Dawson Dr';
        $line2 = 'Suite 11-' . $user->id . ' ' . ($user->store_id ? e($user->store->name) : '');
        $line3 = 'Newark, DE 19712-0825';
        $phone = 'Phone: 858-633-6353';

        return "$name<br />$line1<br />$line2<br />$line3<br />$phone" . '
        <span class="us-address" type="button" data-toggle="popover" title="Address info" data-content="<b>' . $line1 . '</b> Address line 1 <br /><b>' . $line2 . '</b> Address line 2 with your ID encoded <br /><b>Newark</b> - city <br /> <b>DE</b> - Delaware state <br /><b>19712-0825</b> - zip code<br /><i>The provided phone is used for stores only!</i>">
		<span class="glyphicon glyphicon-info-sign"></span>
        </span>
        <style>.popover{width:300px;}</style>
        ';
    }
}