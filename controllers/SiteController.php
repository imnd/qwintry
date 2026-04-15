<?php
namespace app\controllers;

use Yii;
use app\models\LoginForm;
use app\models\PasswordResetRequestForm;
use app\models\ResetPasswordForm;
use app\models\User;
use app\models\ContactForm;
use yii\base\InvalidParamException;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

/**
 * Site controller
 */
class SiteController extends Controller
{
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'only' => ['logout', 'signup'],
                'rules' => [
                    [
                        'actions' => ['signup', 'cam-picture'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                    [
                        'actions' => ['take-picture'],
                        'allow' => true,
                        'roles' => [User::ROLE_WH_OPERATOR]
                    ]
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * @inheritdoc
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
                'view' => $this->getErrorView(),
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Resolves error view file alias
     *
     * @return string
     */
    public function getErrorView()
    {
        if (!empty(\Yii::$app->user->identity)) {
            if (\Yii::$app->user->identity->role != User::ROLE_CUSTOMER_ID) {
                return 'error';
            }
        }
        return 'clientError';
    }

    /**
     * (non-PHPdoc)
     * @see \yii\web\Controller::beforeAction()
     */
    public function beforeAction($action)
    {
        if ($action->id = 'take-picture' && Yii::$app->request->getIsPost()) {
            $this->enableCsrfValidation = false;
            return parent::beforeAction($action);
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        return $this->renderStoreTemplate('index');
    }

    public function renderStoreTemplate($view, $params = [])
    {
        if (!empty(Yii::$app->currentStore->id)) {
            $templateClass = Yii::$app->currentStore->template_class;
        }

        if (!empty($templateClass)) {
            $file = Yii::$app->controller->module->getViewPath() . DIRECTORY_SEPARATOR . 'site/' . ltrim($view, '/') . '-' . $templateClass . '.php';
            if (file_exists($file)) {
                $view = ltrim($view, '/') . '-' . $templateClass;
            }
        }

        $output = $this->getView()->render($view, $params, $this);
        $layoutFile = $this->findLayoutFile($this->getView());
        if ($layoutFile !== false) {
            return $this->getView()->renderFile($layoutFile, ['content' => $output], $this);
        } else {
            return $output;
        }
    }

    public function actionLogin()
    {
        if (!\Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        } else {
            return $this->render('login', [
                'model' => $model,
            ]);
        }
    }

    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    public function actionApiDocs()
    {
        return $this->render('apiDocs');
    }

    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->contact(Yii::$app->params['adminEmail'])) {
                Yii::$app->session->setFlash('success', 'Thank you for contacting us. We will respond to you as soon as possible.');
            } else {
                Yii::$app->session->setFlash('error', 'There was an error sending email.');
            }

            return $this->refresh();
        } else {
            return $this->render('contact', [
                'model' => $model,
            ]);
        }
    }

    public function actionAbout()
    {
        return $this->renderStoreTemplate('about');
    }

    public function actionSignup()
    {
        $model = new User();
        $model->setScenario('signup');
        if ($model->load($_POST) && $model->validate()) {
            $model->username = $model->email;

            if (!empty(Yii::$app->currentStore->id)) {
                $model->store_id = Yii::$app->currentStore->id;
            }

            $model->save(false);

            // additional User::findByEmail($model->email) call to go through checks
            // like if it is customer with no store attached (cant login) - that means admin needs to manually approve him 
            // (e.g. promote to ROLE_STORE_OPERATOR) before he can login to ff main website
            if (User::findByEmail($model->email) && Yii::$app->getUser()->login($model)) {
                Yii::$app->getSession()->setFlash('success', 'You\'ve been successfully registered and logged in!');
            } else {
                Yii::$app->session->addFlash('success', 'Your account was created!');
            }

            return $this->goHome();
        }

        return $this->render('signup', [
            'model' => $model,
        ]);
    }

    public function actionRequestPasswordReset()
    {
        $model = new PasswordResetRequestForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail()) {
                Yii::$app->getSession()->setFlash('success', 'Check your email for further instructions.');

                return $this->goHome();
            } else {
                Yii::$app->getSession()->setFlash('error', 'Sorry, we are unable to reset password for email provided.');
            }
        }

        return $this->render('requestPasswordResetToken', [
            'model' => $model,
        ]);
    }

    public function actionResetPassword($token)
    {
        try {
            $model = new ResetPasswordForm($token);
        } catch (InvalidParamException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->resetPassword()) {
            Yii::$app->getSession()->setFlash('success', 'New password was saved.');

            return $this->goHome();
        }

        return $this->render('resetPassword', [
            'model' => $model,
        ]);
    }

    protected function resolvePictureFilePath($id)
    {
        return Yii::getAlias('@privatefiles') . '/camera/' . $id . '.jpg';
    }

    /**
     * Takes a picture from RAW input and saves into @web/camera/upload
     *
     * @return string
     */
    public function actionTakePicture()
    {
        if (Yii::$app->request->getIsPost()) {
            $filename = date('YmdHis') . rand(0, 1000000000);
            $filepath = $this->resolvePictureFilePath($filename);
            $webpath = 'site/cam-picture?id=' . $filename;
            $result = file_put_contents($filepath, file_get_contents('php://input'));
            if (!$result) {
                echo "ERROR: Failed to write data to " . $filename . ", check permissions\n";
                exit();
            }
            $url = 'http://' . $_SERVER['HTTP_HOST'] . '/' . $webpath;
            echo $url;
        } else {
            return $this->render('take-picture');
        }
    }

    public function actionCamPicture($id)
    {
        echo @file_get_contents($this->resolvePictureFilePath($id));
    }
}