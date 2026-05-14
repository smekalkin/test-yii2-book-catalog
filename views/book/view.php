<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use Yii;

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Книги', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="book-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (!Yii::$app->user->isGuest): ?>
    <p>
        <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Вы уверены, что хотите удалить эту книгу?',
                'method' => 'post',
            ],
        ]) ?>
    </p>
    <?php endif; ?>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'title:text:Название',
            'year:text:Год издания',
            'description:ntext:Описание',
            'isbn:text:ISBN',
            [
                'label' => 'Обложка',
                'format' => 'html',
                'value' => $model->cover_image ? Html::img($model->cover_image, ['width' => '200px']) : '—',
            ],
        ],
    ]) ?>

    <h3>Авторы</h3>
    <?php if (!empty($authors)): ?>
        <ul>
            <?php foreach ($authors as $author): ?>
                <li><?= Html::a(Html::encode($author->name), ['/author/view', 'id' => $author->id]) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Авторы не указаны.</p>
    <?php endif; ?>
</div>
