<?php
namespace app\components;

use yii\base\Component;
use app\models\Logistics;
use app\models\Store;
use app\helpers\UnitsHelper;

class Calculator extends Component
{
    public function outgoingStorage($model)
    {
        return 0;
    }

    public function outgoingSpecRequests($model)
    {
        return 0;
    }

    public function outgoingConsolidation($model)
    {
        $fee = (float)$model->store->getSettingValue('store_invoice_incoming_fee', 0);

        return round(count($model->incoming) * $fee, 2);
    }

    public function materialsByDimensions($dimensions)
    {
        $dim = explode('x', strtolower($dimensions));
        $dimSum = $dim[0] + $dim[1] + $dim[2];

        $boxRates = [
            '>12' => 1.1,
            12 => 1.2,
            13 => 1.5,
            14 => 1.7,
            15 => 1.7,
            16 => 1.9,
            17 => 2.0,
            18 => 2.1,
            19 => 2.2,
            20 => 2.3,
            21 => 2.5,
            22 => 2.6,
            23 => 2.7,
            24 => 2.8,
            25 => 2.9,
            26 => 3.1,
            27 => 4,
            '<27' => 5
        ];

        $materials = 0;

        if ($dimSum < 12) {
            $materials = $boxRates['>12'];
        } else if ($dimSum > 27) {
            $materials = $boxRates['<27'];
        } else {
            $materials = $boxRates[$dimSum];
        }

        return $materials;
    }

    /**
     * This is a function that calculates invoices for outgoing. It calculates invoice for store.
     * $params is an array of :
     * [
     *      'method' => 'express',
     *      'country_code' => 'RU',
     *      'zip' => '234344', // for domestic shipments, zip is required
     *      'weight' => 5, // in LB
     *      'dimensions' => '4x5x12', // size in inches
     *      'storage' => 6, // in USD, typically calculated via outgoingStorage()
     *      'packing' => 5, // in USD, typically calculated via outgoingPacking()
     *      'spec_requests' => 7, // in USD, typically calculated via outgoingSpecRequests()
     *      'materials' => 9, // in USD, typically calculated via materialsByDimensions()
     *      'other' => 0, // in USD, misc arbitrary charges
     *      'security_tape' => true, // whether outgoing has Security Tape option was activated
     *      'insurance' => true, // whether Insurance option was activated
     *      'items_value' => 400, // customs items value in USD
     *      'consolidation' => 4, // in USD, fee for consolidation, typically calculated via outgoingConsolidation()
     * ]
     */
    public function calculateTotalCustomer($params)
    {
    }

    public function calculateTotalStore($params)
    {
    }

    public function calculateTotal($params)
    {
        $result = [];
        $method = $params['method'];
        $shipComponent = Logistics::getShipComponent($method);
        $weight = UnitsHelper::toLb($params['weight']);
        $carrier = Logistics::getCarrier($method);
        if ($carrier===Logistics::CARRIER_USPS) {
            $shippingRetailRate = $shipComponent->getRate([
                'method' => $method,
                'pricing' => 'Retail',
                'country_code' => $params['country_code'],
                'weight' => $weight,
                'dest_zip' => $params['zip'],
            ]);
            if (!$shippingRetailRate['result'])
                throw new \yii\base\Exception($shippingRetailRate['errorMessage']);

            $result['shipping_retail'] = $shippingRetailRate['result'];

            $shippingInternal = $shipComponent->getRate([
                'method' => $method,
                'country_code' => $params['country_code'],
                'weight' => $weight,
                'dest_zip' => $params['zip'],
            ]);
            if (!$shippingInternal['result'])
                throw new \yii\base\Exception($shippingInternal['errorMessage']);

            $result['shipping_internal'] = $shippingInternal['result'];
        }
        $store = Store::findOne($params['store_id']);
        if ($carrier===Logistics::CARRIER_USPS) {
            $result['shipping'] = round($shippingRetailRate['result'], 2);
        } else {
            $address = \app\models\Address::findOne(['id'=>$params['address_id']]);
            $result = $shipComponent->getCost([
                'method'=>$method,
                'addr_country'=>$params['country_code'],
                'addr_zip'=>$params['zip'],
                'addr_line1'=>$address->line1,
                'addr_line2'=>$address->line2,
                'addr_city'=>$address->city,
                'addr_state'=>$address->state,
                'weight'=>$weight,
                'insurance'=>$params['insurance'],
                'items_value'=>$params['items_value'],
            ], $store->getApiKey());
        }
        $result['security_tape'] = empty($params['security_tape']) ? 0 : 2;
        $result['insurance'] = empty($params['insurance']) ? 0 : (ceil($params['items_value'] / 100) * 2);
        $result['consolidation'] = $params['consolidation'];

        // calc total
        $result['total'] = $result['shipping'] + $result['security_tape'] + $result['consolidation'] + $result['insurance'];

        // now add params entered as USD
        $result['storage'] = $params['storage'];
        $result['spec_requests'] = $params['spec_requests'];
        $result['packing'] = $params['packing'];
        $result['materials'] = $params['materials'];
        $result['other'] = $params['other'];
        $result['weight'] = $weight;
        $result['total'] += ($result['spec_requests'] + $result['packing'] + $result['materials'] + $result['storage'] + $result['other']);

        return $result;
    }
}