<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Book;
use app\models\AuthorBook;
use app\models\Subscription;
use yii\data\ActiveDataProvider;
use yii\web\UploadedFile;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use Yii;

class BookController extends Controller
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
                        'actions' => ['index', 'view', 'report'],
                        'allow' => true,
                        'roles' => ['@', '?'],
                    ],
                    [
                        'actions' => ['create', 'update', 'delete'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists all Book models.
     * @return mixed
     */
    public function actionIndex(): string
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Book::find(),
            'sort' => [
                'defaultOrder' => ['id' => SORT_DESC],
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Book model.
     * @param int $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView(int $id): string
    {
        $model = $this->findModel($id);
        $authors = $model->getAuthors()->all();

        return $this->render('view', [
            'model' => $model,
            'authors' => $authors,
        ]);
    }

    /**
     * Creates a new Book model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate(): Response|string
    {
        $model = new Book();
        $model->scenario = Book::SCENARIO_DEFAULT;

        if ($model->load($this->request->post())) {
            $model->imageFile = UploadedFile::getInstance($model, 'imageFile');
            if ($model->validate() && $model->uploadCover() && $model->save()) {
                $this->saveAuthors($model);
                $this->sendSubscriptionNotifications($model);
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        $authors = \app\models\Author::find()->all();

        return $this->render('create', [
            'model' => $model,
            'authors' => $authors,
        ]);
    }

    /**
     * Updates an existing Book model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate(int $id): Response|string
    {
        $model = $this->findModel($id);

        if ($model->load($this->request->post())) {
            $model->imageFile = UploadedFile::getInstance($model, 'imageFile');
            if ($model->validate() && $model->uploadCover() && $model->save()) {
                $this->saveAuthors($model);
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        $authors = \app\models\Author::find()->all();
        $selectedAuthorIds = $model->getAuthors()->select('id')->column();

        return $this->render('update', [
            'model' => $model,
            'authors' => $authors,
            'selectedAuthorIds' => $selectedAuthorIds,
        ]);
    }

    /**
     * Deletes an existing Book model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete(int $id): Response
    {
        $model = $this->findModel($id);
        $model->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Book model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id
     * @return Book the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel(int $id): Book
    {
        if (($model = Book::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    /**
     * Saves authors for the book.
     * @param Book $model
     */
    protected function saveAuthors(Book $model): void
    {
        $selectedAuthorIds = $this->request->post('author_ids', []);
        $model->unlinkAll('authors', true);

        foreach ($selectedAuthorIds as $authorId) {
            $authorBook = new AuthorBook();
            $authorBook->book_id = $model->id;
            $authorBook->author_id = $authorId;
            $authorBook->save();
        }
    }

    /**
     * Sends SMS notifications to subscribers when a new book is created.
     * @param Book $model
     */
    protected function sendSubscriptionNotifications(Book $model): void
    {
        // Get all unique author IDs for this book
        $authorIds = $model->getAuthors()->select('id')->column();
        
        if (empty($authorIds)) {
            return;
        }

        // Get all subscriptions for these authors
        $subscriptions = Subscription::find()
            ->where(['author_id' => $authorIds])
            ->all();

        if (empty($subscriptions)) {
            return;
        }

        // Send SMS to each subscriber
        foreach ($subscriptions as $subscription) {
            $message = "Новая книга «{$model->title}» автора {$subscription->author->name} добавлена в каталог!";
            Yii::$app->smsService->send($subscription->phone, $message);
        }
    }
}