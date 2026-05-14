<?php

use yii\helpers\Html;
use yii\grid\GridView;
use Yii;

$this->title = 'Книги';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="book-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (!Yii::$app->user->isGuest): ?>
    <p>
        <?= Html::a('Добавить книгу', ['create'], ['class' => 'btn btn-success']) ?>
    </p>
    <?php endif; ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'title:text:Название',
            'year:text:Год издания',
            'isbn:text:ISBN',
            [
                'attribute' => 'cover_image',
                'label' => 'Обложка',
                'format' => 'html',
                'value' => function ($model) {
                    if ($model->cover_image) {
                        return Html::img($model->cover_image, ['width' => '50px']);
                    }
                    return '—';
                },
            ],
            'description:ntext:Описание',
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view} {update} {delete}',
                'buttons' => [
                    'update' => function ($url, $model) {
                        return Yii::$app->user->isGuest ? '' : Html::a('<span class="glyphicon glyphicon-pencil"></span>', $url, ['title' => 'Редактировать']);
                    },
                    'delete' => function ($url, $model) {
                        return Yii::$app->user->isGuest ? '' : Html::a('<span class="glyphicon glyphicon-trash"></span>', $url, [
                            'title' => 'Удалить',
                            'data' => ['confirm' => 'Вы уверены?', 'method' => 'post'],
                        ]);
                    },
                ],
            ],
        ],
    ]); ?>
</div>
