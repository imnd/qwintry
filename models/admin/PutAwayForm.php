<?php

namespace app\models\admin;

use Yii;
use yii\base\model;
use app\models\Incoming;

class PutAwayForm extends Model
{

    public $partNumber;
    public $partNumbers; // for mass put away
    public $bulk;
    public $location = '';
    public $relocate = false;

    public function rules()
    {
        return [
            [['partNumber', 'partNumbers', 'location'], 'safe'],
            ['location', 'required'],
            [['bulk', 'relocate'], 'boolean']
        ];
    }

    public function save()
    {

        $ids = [];

        if ($this->bulk) {
            $idsRaw = explode("\n", $this->partNumbers);

            foreach ($idsRaw as $raw) {
                $raw = trim($raw);
                if (!empty($raw)) {
                    $ids[] = $raw;
                }
            }

            //$shipments = Shipment::find()->where(['tracking' => $trackings])->all();
            $attribute = 'partNumbers';
        } else {
            $ids[] = $this->partNumber;
            $attribute = 'partNumber';
            //$shipments = Shipment::find()->where(['tracking' => $this->tracking])->all();
        }


        $items = [];
        foreach ($ids as $id) {
            $item = Incoming::find()->where(['part_number' => $id])->one();

            if (!$item) {
                $this->addError($attribute, strtr('@item not found', ['@item' => $id]));
                return false;
            }
            /*
                  if ($shipment->broker_status == Shipment::BROKER_STATUS_PROBLEM) {
                    Yii::$app->session->setFlash('warning', strtr('<b>Broker active issue:</b> @err (@broker)', ['@err' =>
                      $shipment->tracking . ': ' . e($shipment->broker_message), '@broker' => $shipment->getActiveBroker()]));
                  }
            */
            if (!$this->relocate && !empty($item->location)) {
                $this->addError($attribute, strtr('@item is already located in @location', [
                    '@item' => $item->part_number,
                    '@location' => $item->location
                ]));
                return false;
            }


            $items[] = $item;
        }


        foreach ($items as $item) {
            $item->location = $this->location;
            $item->save(false);
        }

        Yii::$app->session->setFlash('success', strtr('@items saved to @location', [
            '@items' => implode(', ', $ids),
            '@location' => $this->location
        ]));

        return true;


    }

}