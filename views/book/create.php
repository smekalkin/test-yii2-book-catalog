<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Добавить книгу';
$this->params['breadcrumbs'][] = ['label' => 'Книги', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="book-create">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'year')->textInput() ?>
    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>
    <?= $form->field($model, 'isbn')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'imageFile')->fileInput(['accept' => 'image/*']) ?>

    <h4>Авторы</h4>
    <?php if (!empty($authors)): ?>
        <?php foreach ($authors as $author): ?>
            <label>
                <input type="checkbox" name="author_ids[]" value="<?= $author->id ?>">
                <?= Html::encode($author->name) ?>
            </label><br>
        <?php endforeach; ?>
    <?php else: ?>
        <p>Нет доступных авторов. <a href="/author/create">Добавить автора</a></p>
    <?php endif; ?>

    <div class="form-group mt-3">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
