<?php
/**
 * @author Andrey Serdjuk
 * @link imndsu@gmail.com
 * @copyright Copyright (c) 2016 Quintry
 */

namespace app\modules\api\behaviors;

use Yii;
use yii\base\Behavior;
use app\modules\api\exceptions\UnprocessableException;
use app\models\Declaration;

/**
 * @author imnd <imndsu@gmail.com>
 * @since 2.0
 * 
 * @method void updateDeclaration
 */
class DeclarationBehavior extends Behavior
{
    /**
     * Updates the declaration of this expected incoming
     *
     * @return bool whether operation has successfully completed
     */
    public function updateDeclaration()
    {
        if ($decl = $this->owner->declaration) {
            $decl->delete();
        }
        $decl = new Declaration;
        $decl->ownerId = $this->owner->id;
        $decl->ownerType = Declaration::getOwnerType($this->owner);

        $declaration = Yii::$app->getRequest()->getBodyParam('declaration');
        if (!empty($declaration['country']))
            $decl->country = $declaration['country'];
        
        $decl->carrier = $declaration['carrier'];
        $decl->save(false);

        $totalValue = $totalWeight = 0;
        $items = $declaration['items'];
        foreach ($items as $item) {
            if (!is_array($item))
                throw new UnprocessableException('Bad format of one of items.');

            foreach (['descr', 'quantity', 'totalValue'] as $param)
                if (!isset($item[$param]))
                    throw new UnprocessableException("Parameter '$param' is not defined in one of incomings.");

            $declItem = new \app\models\Item;
            $declItem->descr = $item['descr'];
            if (!empty($item['descrLocal']))
                $declItem->descrLocal = $item['descrLocal'];
            if (!empty($item['url']))
                $declItem->url = $item['url'];

            $declItem->quantity = $item['quantity'];
            $totalValue += $declItem->totalValue = $item['totalValue'];
            if (!empty($item['totalWeight']))
                $totalWeight += $declItem->totalWeight = $item['totalWeight'];

            $declItem->declId = $decl->id;
            if (!$declItem->save()) {
                if ($declItem->hasErrors())
                    $msg = json_encode($declItem->getErrors());
                else
                    $msg = 'Unable to update the declaration of selected expected incoming.';

                throw new UnprocessableException($msg);
            }
        }
        $decl->value = $totalValue;
        $decl->weight = $totalWeight;
        $decl->save(false);
    }
}
