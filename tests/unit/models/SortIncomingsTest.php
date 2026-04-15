<?php

namespace tests\unit\models;

use Yii;
use yii\codeception\TestCase;
use ReflectionClass;

use app\models\admin\PickJob;


class SortIncomingsTest extends TestCase
{
    public function testSortItems()
    {
        $pickJob = new PickJob();
        $reflector = new ReflectionClass('app\models\admin\PickJob');

        $sortItems = $reflector->getMethod('sortItems');
        $sortItems->setAccessible(true);

        $notSortedItems = [
            ['location' => 'C5B-132-12'],
            ['location' => 'R1B-332-12'],
            ['location' => 'R2A-234-12'],
            ['location' => 'R1A-234-10'],
            ['location' => 'A1A-334-10'],
            ['location' => 'B1A-234-5'],
            ['location' => 'R1A-334-1'],
            ['location' => 'R1A-334-10'],
        ];
        $sortedItems = [
            ['location' => 'A1A-334-10'],
            ['location' => 'B1A-234-5'],
            ['location' => 'C5B-132-12'],
            ['location' => 'R1A-234-10'],
            ['location' => 'R1A-334-1'],
            ['location' => 'R1A-334-10'],
            ['location' => 'R1B-332-12'],
            ['location' => 'R2A-234-12'],
        ];

        $result = $sortItems->invokeArgs($pickJob, [$notSortedItems]);

        $this->assertEquals($sortedItems, $result);
    }
}