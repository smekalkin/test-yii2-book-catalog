<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Author;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;

class ReportController extends Controller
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
                        'actions' => ['top-authors'],
                        'allow' => true,
                        'roles' => ['@', '?'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [],
            ],
        ];
    }

    /**
     * Displays top 10 authors by book count for a given year.
     * @param int|null $year
     * @return string
     */
    public function actionTopAuthors(?int $year = null): string
    {
        if ($year === null) {
            $year = (int)date('Y');
        }

        $query = Author::find()
            ->select(['author.*', 'book_count' => 'COUNT(book.id)'])
            ->innerJoin('author_book', 'author.id = author_book.author_id')
            ->innerJoin('book', 'book.id = author_book.book_id')
            ->where(['book.year' => $year])
            ->groupBy('author.id')
            ->orderBy(['book_count' => SORT_DESC])
            ->limit(10);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        return $this->render('top-authors', [
            'dataProvider' => $dataProvider,
            'year' => $year,
        ]);
    }
}