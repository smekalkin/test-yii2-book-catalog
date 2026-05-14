<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use Yii;

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Авторы', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="author-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (!Yii::$app->user->isGuest): ?>
    <p>
        <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Вы уверены, что хотите удалить этого автора?',
                'method' => 'post',
            ],
        ]) ?>
    </p>
    <?php endif; ?>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'name:text:ФИО',
        ],
    ]) ?>

    <?php if (Yii::$app->user->isGuest): ?>
    <div class="subscribe-form mt-3 mb-4">
        <h3>Подписаться на новые книги</h3>
        <p>Введите номер телефона, чтобы получать SMS при выходе новых книг этого автора.</p>
        <form action="<?= \yii\helpers\Url::to(['/subscription/subscribe', 'author_id' => $model->id]) ?>" method="post">
            <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>" value="<?= Yii::$app->request->csrfToken ?>">
            <div class="input-group" style="max-width:350px">
                <input type="tel" name="phone" class="form-control" placeholder="+79991234567" required>
                <button type="submit" class="btn btn-outline-primary">Подписаться</button>
            </div>
        </form>
    </div>
    <?php endif; ?>

    <h3>Книги</h3>
    <?php if (!empty($books)): ?>
        <ul>
            <?php foreach ($books as $book): ?>
                <li><?= Html::a(Html::encode($book->title), ['book/view', 'id' => $book->id]) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Книги не найдены.</p>
    <?php endif; ?>
</div>
