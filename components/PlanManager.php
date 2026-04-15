<?php
namespace app\components;

use yii\base\Component;

class PlanManager extends Component
{
    const PLAN_RETAIL = 1;
    const PLAN_2 = 2;
    const PLAN_3 = 3;

    public $pmi = [
        0 => [ // 0.5lb
            self::PLAN_2 => 38.44,
        ],
        1 => [
            self::PLAN_2 => 41.76,
        ],
        2 => [
            self::PLAN_2 => 45.81,
        ],
        3 => [
            self::PLAN_2 => 49.87,
        ],
        4 => [
            self::PLAN_2 => 53.93
        ],
        5 => [
            self::PLAN_2 => 57.06
        ],
        6 => [
            self::PLAN_2 => 60.72
        ]
    ];

    public $emi = [
        1 => [
            self::PLAN_2 => 41.76,
        ],
        2 => [
            self::PLAN_2 => 45.81,
        ],
        3 => [
            self::PLAN_2 => 49.87,
        ],
        4 => [
            self::PLAN_2 => 53.93
        ],
        5 => [
            self::PLAN_2 => 57.06
        ],
        6 => [
            self::PLAN_2 => 60.72
        ]
    ];

    public $qwl = [

    ];
}