<?php
namespace app\helpers;

// TODO: переделать в поведение
class WebhookHelper
{
    /**
     * Sends POST request to the given page
     * 
     * @return void
     */
    public static function send(\yii\db\ActiveRecord $model, $insert, $changedAttributes)
    {
        if (!$webhookUrl = $model->store->getSettingValue('webhook_url')) {
            return;
        }
        $modelName = (new \ReflectionClass($model))->getShortName();
        $data = [
            'eventType' => strtolower($modelName) . '-' . ($insert ? 'create' : 'update'),
            'model' => $model->toArray(),
        ];
        if (!$insert && !empty($changedAttributes)) {
            $diff = array();
            foreach ($changedAttributes as $attrName => $oldAttrValue) {
                if ($oldAttrValue != $model->$attrName) {
                    $diff[$attrName] = [$oldAttrValue, $model->$attrName];
                }
            }
            unset($diff['update_time']);
            if (count($diff)) {
                $data['changedFields'] = $diff;
            }
        }
        $data = json_encode($data);
        $storeApiKey = $model->store->getApiKey();
        exec("curl -H \"Content-Type: application/json\" -H \"Authorization: Bearer $storeApiKey\" -X POST -d \"$data\"  $webhookUrl > /dev/null 2>&1 &");
    }
}
