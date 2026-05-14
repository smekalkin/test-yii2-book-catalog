<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Редактирование: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Книги', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Редактирование';
?>
<div class="book-update">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'year')->textInput() ?>
    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>
    <?= $form->field($model, 'isbn')->textInput(['maxlength' => true]) ?>

    <?php if ($model->cover_image): ?>
    <div class="mb-2">
        <label class="control-label">Текущая обложка</label><br>
        <?= Html::img($model->cover_image, ['width' => '120px', 'class' => 'img-thumbnail']) ?>
    </div>
    <?php endif; ?>
    <?= $form->field($model, 'imageFile')->fileInput(['accept' => 'image/*'])->label('Новая обложка (оставьте пустым, чтобы сохранить текущую)') ?>

    <h4>Авторы</h4>
    <?php if (!empty($authors)): ?>
        <?php foreach ($authors as $author): ?>
            <label>
                <input type="checkbox" name="author_ids[]" value="<?= $author->id ?>"
                    <?= in_array($author->id, $selectedAuthorIds) ? 'checked' : '' ?>>
                <?= Html::encode($author->name) ?>
            </label><br>
        <?php endforeach; ?>
    <?php endif; ?>

    <div class="form-group mt-3">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
