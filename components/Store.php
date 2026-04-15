<?php

namespace app\components;

use \yii\base\Component;
use \app\models\Store as StoreModel;


class Store extends Component
{
    private $currentStore;
    public $id;

    public function init()
    {
        $this->currentStore = StoreModel::getCurrent();
        if ($this->currentStore) {
            $this->id = $this->currentStore->id; // magic getter does not work properly with empty() and isset() for some reason
        }
    }

    /**
     * Use for call another functions of S3Client
     * @param string $func
     * @param array $args
     * @return mixed
     * @throws \yii\base\Exception
     */
    public function __call($func, $args)
    {
        return call_user_func([$this->currentStore, $func], $args[0]);
    }

    public function __get($name)
    {
        return isset ($this->currentStore->{$name}) ? $this->currentStore->{$name} : null;
    }
}