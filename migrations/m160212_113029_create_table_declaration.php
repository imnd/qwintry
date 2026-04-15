<?php

use yii\db\Schema;
use yii\db\Migration;
use app\models\Declaration;
use app\models\Logistics;
use app\models\Item;

class m160212_113029_create_table_declaration extends Migration
{
    public function up()
    {
        $this->dropColumn('incoming', 'declType');
        $this->dropColumn('expected_incoming', 'declType');
        $this->dropColumn('outgoing', 'declType');
        $this->execute("
            CREATE TABLE `declaration` (
                `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
                `country` varchar(2) COLLATE utf8_unicode_ci NOT NULL DEFAULT 'US' COMMENT 'iso country code',
                `ownerId` int(11) unsigned NOT NULL,
                `ownerType` enum('outgoing','expected_incoming','incoming') COLLATE utf8_unicode_ci NOT NULL,
                `carrier` varchar(10) COLLATE utf8_unicode_ci NOT NULL,
                `weight` decimal(6,2) unsigned NOT NULL COMMENT 'total weight of all items',
                `value` decimal(8,2) unsigned NOT NULL COMMENT 'total value of all items',
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
            ALTER TABLE `item` CHANGE `descr_ru` `descrLocal` varchar(255);
            ALTER TABLE `item` CHANGE `qty` `quantity` tinyint(1);
            ALTER TABLE `item` ADD COLUMN `declId` int(11) unsigned AFTER `parent_id`;
            ALTER TABLE `item` ADD FOREIGN KEY (`declId`) REFERENCES declaration(`id`);
            ALTER TABLE `item` ADD CONSTRAINT `item_ibfk` FOREIGN KEY (`declId`) REFERENCES `declaration` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
        ");
        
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
                $decl->carrier = isset($itemParent['method']) ? Logistics::getCarrier($itemParent['method']) : '';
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
        $this->dropColumn('item', 'parent_type');
        $this->dropColumn('item', 'parent_id');
    }

    public function down()
    {
        $this->dropTable('declaration');
        $this->addColumn('incoming', 'declType', 'VARCHAR(10) NOT NULL ');
        $this->addColumn('expected_incoming', 'declType', 'VARCHAR(10) NOT NULL ');
        $this->addColumn('outgoing', 'declType', 'VARCHAR(10) NOT NULL ');
        $this->execute('
            ALTER TABLE `item` CHANGE `descrLocal` `descr_ru` varchar(255);
            ALTER TABLE `item` CHANGE `quantity` `qty` tinyint(1);
        ');
        $this->dropColumn('item', 'declId');

        return true;
    }
}
