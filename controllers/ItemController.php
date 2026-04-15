<?php

namespace app\controllers;

use Yii;
use app\models\Declaration;
use app\models\Item;
use app\models\ItemSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * ItemController implements the CRUD actions for Item model.
 */
class ItemController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['post'],
                ],
            ],
        ];
    }

    /**
     * Lists all Item models.
     * @return mixed
     */
    public function actionIndex($parentType, $parentId)
    {
        $searchModel = new ItemSearch;
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $searchModel->search(Yii::$app->request->queryParams),
        ]);
    }

    /**
     * Displays a single Item model.
     * @param string $id
     * @return mixed
     */
    public function actionView($parentType, $parentId)
    {
        $parentModelName = Declaration::ownerModelName($parentType);
        if (!$parentModel = $parentModelName::findOne($parentId)) {
            throw new \yii\web\ForbiddenHttpException("No such parent");
        }
        return $this->render('view', [
            'items' => Declaration::getItemsByOwner($parentModel),
            'parent' => $parentModel,
            'parentType' => $parentType
        ]);
    }

    /**
     * Creates a new Item model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Item();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('create', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Updates an existing Item model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param string $id
     * @return mixed
     */
    public function actionUpdate($parentType, $parentId)
    {
        $parentModelName = Declaration::ownerModelName($parentType);
        if (!$parent = $parentModelName::findOne($parentId)) {
            throw new \yii\web\ForbiddenHttpException("No such parent");
        }

        $country = 'US';
        $declMethod = 'usps';
        if ($post = Yii::$app->request->post()) {
            $items = [];
            $valid = true;
            // validate items post data
            foreach ($post['Item'] as $itemData) {
                $item = new Item;
                $item->setAttributes($itemData);
                $items[] = $item;
                if (!$item->validate()) {
                    $valid = false;
                    break;
                }
            }
            if ($valid) {
                Declaration::deleteByOwnerId($parentId, $parentType);
                if (!empty($items)) {
                    $decl = new Declaration;
                    $decl->country = $post['Declaration']['country'];
                    $decl->carrier = $post['Declaration']['declCarrier'];
                    $decl->ownerType = $parentType;
                    $decl->ownerId = $parentId;
                    $decl->save(false);
                    $totalValue = 0;
                    foreach ($items as $item) {
                        if (!empty($item->descr)) {
                            $totalValue += $item->totalValue;
                            $item->declId = $decl->id;
                            $item->save(false);
                        }
                    }
                    $decl->value = $totalValue;
                    $decl->save(false);
                }
                Yii::$app->session->setFlash('success', 'Customs items were saved successfully!');
                return $this->redirect([
                    'update',
                    'parentType' => $parentType,
                    'parentId' => $parentId
                ]);
            }
        } else {
            if ($decl = Declaration::findByOwnerId($parentId, $parentType)) {
                $declMethod = $decl->method;
                $country = $decl->country;
                $items = $decl->items;
            } else {
                $items = [];
            }
            $items[] = new Item;
        }

        return $this->render('update', compact('country', 'declCarrier', 'items', 'parent', 'parentType'));
    }

    /**
     * Deletes an existing Item model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param string $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Item model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param string $id
     * @return Item the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Item::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
