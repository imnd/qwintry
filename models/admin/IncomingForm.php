<?php

namespace app\models\admin;

use Yii;
use yii\base\Model;
use app\models\Incoming;

class IncomingForm extends Model
{
    public $cam_picture_base64;

    public function rules()
    {
        return [
            [['cam_picture_base64', 'cam_picture_base64_ext', 'location'], 'safe'], // @TODO: implement scenarios() method to protect these!
            [['status', 'shop', 'weight', 'tracking', 'user_id', 'part_number'], 'required'],
            [['expected_incoming_id', 'user_id', 'outgoing_id', 'create_time', 'update_time', 'store_id'], 'integer'],
            [['weight'], 'number'],
            [['status'], 'string', 'max' => 50],
            [['tracking', 'shop', 'op_notes'], 'string', 'max' => 255],
            [['decl_type'], 'string', 'max' => 10],
            [['cam_picture_id'], 'string', 'max' => 256],
        ];
    }

    public function save()
    {
        
    }
}