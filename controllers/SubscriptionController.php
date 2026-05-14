<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Author;
use app\models\Subscription;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\Response;

class SubscriptionController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['subscribe', 'unsubscribe'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'subscribe' => ['POST'],
                    'unsubscribe' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Subscribe to author notifications.
     * @param int $author_id
     * @return Response
     */
    public function actionSubscribe(int $author_id): Response
    {
        $model = new Subscription();
        $model->author_id = $author_id;
        $model->phone = $this->request->post('phone', '');
        $model->created_at = date('Y-m-d H:i:s');

        if ($model->save()) {
            Yii::$app->session->setFlash('success', 'You have successfully subscribed to author notifications.');
        } else {
            Yii::$app->session->setFlash('error', 'Failed to subscribe: ' . implode(', ', $model->getErrorSummary(true)));
        }

        return $this->redirect(['book/index']);
    }

    /**
     * Unsubscribe from author notifications.
     * @param int $id
     * @return Response
     */
    public function actionUnsubscribe(int $id): Response
    {
        $model = Subscription::findOne($id);
        if ($model !== null) {
            $model->delete();
            Yii::$app->session->setFlash('success', 'You have unsubscribed from author notifications.');
        }

        return $this->redirect(['book/index']);
    }
}