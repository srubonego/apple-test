<?php

namespace backend\controllers;

use common\models\LoginForm;
use Yii;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use app\models\Apples;
use yii\helpers\Url;

/**
 * Site controller
 */
class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['login', 'error'],
                        'allow' => true,
                    ],
                    [
                        'actions' => ['logout', 'index', 'apples', 'eat', 'drop'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => \yii\web\ErrorAction::class,
            ],
        ];
    }


    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        return $this->render('index');
    }

    /**
     * Displays apples page.
     *
     * @return string
     */
    public function actionApples()
    {
        //сделал для разнообразия не аяксом
        if (isset($_GET['add-new'])) {
            $rand = mt_rand(1, 3);
            for ($i = 1; $i <= $rand; $i++) {
                $apple = new Apples();
                $apple->save();
            }
            $this->response->redirect(Url::to(['site/apples']));
        }

        $apples = Apples::find()
            ->where(['<>', 'status', 'eaten'])
            ->all();

        return $this->render('apples', compact('apples'));
    }

    /**
     * Login action.
     *
     * @return string|Response
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $this->layout = 'blank';

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';

        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    public function actionEat()
    {
        if (Yii::$app->request->isAjax) {
            $data = Yii::$app->request->get();
            $id = (int) $data['id'] ?? 0;
            $bite = (int) $data['bite'] ?? 0;

            $apple = Apples::find()
                ->where(['id' => $id])
                ->one();

            $apple->eat($bite);

            \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return [
                'status' => $apple->status,
                'hitpoints' => $apple->hitpoints,
            ];
        }
    }

    public function actionDrop()
    {
        if (Yii::$app->request->isAjax) {
            $data = Yii::$app->request->get();
            $id = (int) $data['id'] ?? 0;

            $apple = Apples::find()
                ->where(['id' => $id])
                ->one();

            $apple->fallToGround();

            \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return [
                'status' => $apple->status,
                'dropped_at' => date('d.m.Y H:i:s', $apple->dropped_at)
            ];
        }
    }
}
