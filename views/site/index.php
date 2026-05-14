<?php

use yii\helpers\Html;
use yii\grid\GridView;
use Yii;

$this->title = 'Каталог книг';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (!Yii::$app->user->isGuest): ?>
    <p>
        <?= Html::a('Добавить книгу', ['/book/create'], ['class' => 'btn btn-success']) ?>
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
            [
                'attribute' => 'description',
                'label' => 'Описание',
                'format' => 'ntext',
                'contentOptions' => ['style' => 'max-width:250px;overflow:hidden;white-space:nowrap;text-overflow:ellipsis'],
            ],
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view}',
                'buttons' => [
                    'view' => function ($url) {
                        return Html::a('Подробнее', $url, ['class' => 'btn btn-sm btn-outline-secondary']);
                    },
                ],
                'urlCreator' => function ($action, $model) {
                    return \yii\helpers\Url::to(['/book/' . $action, 'id' => $model->id]);
                },
            ],
        ],
    ]); ?>
</div>
