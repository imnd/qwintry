<?php

namespace app\commands;

use Yii;
use yii\console\Controller;
use app\models\Declaration;
use app\models\Item;

/**
 * This command makes migration to new table "declaration".
 * Usage: yii declmigrate
 * @author imnd <imndsu@gmail.com>
 * @since 2.0
 */
class DeclmigrateController extends Controller
{
    public function actionIndex()
    {
        echo "start\n";
        $parentTables = Declaration::getOwnerModelNames();
        foreach ($parentTables as $parentTable => $parentModel) {
            $itemParents = Yii::$app->db->createCommand("
                SELECT i.parent_id, SUM(line_value) AS value, SUM(line_weight) AS weight " . ($parentTable==='outgoing' ? ', p.method' : '') . "
                FROM item i
                JOIN $parentTable p ON p.id=i.parent_id
                GROUP BY parent_id
            ")->queryAll();
            foreach ($itemParents as $itemParent) {
                $decl = new Declaration;
                $decl->country = 'US';
                $decl->ownerId = $itemParent['parent_id'];
                $decl->ownerType = $parentTable;
                $decl->value = is_null($itemParent['value']) ? 0 : $itemParent['value'];
                $decl->weight = is_null($itemParent['weight']) ? 0 : $itemParent['weight'];
                $decl->method = isset($itemParent['method']) ? $itemParent['method'] : '';
                $decl->save(false);
                $items = Item::find()->where([
                    'parent_type' => $parentTable,
                    'parent_id' => $itemParent['parent_id']
                ])->all();
                foreach ($items as $item) {
                    $item->declId = $decl->id;
                    $item->save(false);
                }
            }
        }
        echo "end\n";
    }
}
