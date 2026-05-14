<?php

use yii\helpers\Html;
use yii\grid\GridView;
use Yii;

$this->title = 'Авторы';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="author-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (!Yii::$app->user->isGuest): ?>
    <p>
        <?= Html::a('Добавить автора', ['create'], ['class' => 'btn btn-success']) ?>
    </p>
    <?php endif; ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'name:text:ФИО',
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
