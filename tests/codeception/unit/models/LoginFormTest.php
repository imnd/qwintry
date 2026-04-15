<?php

namespace tests\codeception\unit\models;

use Yii;
use yii\codeception\DbTestCase;
use app\models\LoginForm;
use Codeception\Specify;
use tests\codeception\fixtures\User;
use tests\codeception\unit\DbTestCaseWithStore;

class LoginFormTest extends DbTestCaseWithStore
{
    use Specify;
    
    /**
     * @return []
     */
    public function fixtures()
    {
        return [
            'users' => \tests\codeception\fixtures\User::className(),
            'stores' => \tests\codeception\fixtures\Store::className(),
        ];
    }

    protected function tearDown()
    {
        Yii::$app->user->logout();
        parent::tearDown();
    }

    public function testLoginNoUser()
    {
        $model = new LoginForm([
            'email' => 'not_existing_username',
            'password' => 'not_existing_password',
        ]);

        $this->specify('user should not be able to login, when there is no identity', function () use ($model) {
            expect('model should not login user', $model->login())->false();
            expect('user should not be logged in', Yii::$app->user->isGuest)->true();
        });
    }

    public function testLoginWrongPassword()
    {
        $model = new LoginForm([
            'email' => 'demo',
            'password' => 'wrong_password',
        ]);

        $this->specify('user should not be able to login with wrong password', function () use ($model) {
            expect('model should not login user', $model->login())->false();
            expect('error message should be set', $model->errors)->hasKey('password');
            expect('user should not be logged in', Yii::$app->user->isGuest)->true();
        });
    }
    
    public function testLoginToRootDomain()
    {
        $model = new LoginForm([
            'email' => 'demo@qwintry.com',
            'password' => 'demo',
        ]);
        
        $this->specify('user shouldn\'t be able to login with correct credentials if no store selected', function () use ($model) {
            expect('model shouldn\'t login user', $model->login())->false();
            //expect('error message should be set', $model->errors)->hasKey('password');
            expect('user shouldn\'t be logged in', Yii::$app->user->isGuest)->true();
        });
    }

    public function testLoginCorrect()
    {
        $this->switchSubdomain($this->stores->getModel('sample1')->domain);
        
        $model = new LoginForm([
            'email' => 'demo@qwintry.com',
            'password' => 'demo',
        ]);

        $this->specify('user should be able to login with correct credentials', function () use ($model) {
            expect('model should login user', $model->login())->true();
            expect('error message should not be set', $model->errors)->hasntKey('password');
            expect('user should be logged in', Yii::$app->user->isGuest)->false();
        });
        
        $this->switchRootDomain();
    }

}
