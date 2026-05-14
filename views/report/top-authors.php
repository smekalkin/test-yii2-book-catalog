<?php

use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Топ-10 авторов по количеству книг';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="report-top-authors">
    <h1><?= Html::encode($this->title) ?></h1>

    <form method="get" action="" class="mb-3 d-flex align-items-center gap-2" style="max-width:300px">
        <label for="year-input" class="form-label mb-0">Год:</label>
        <input id="year-input" type="number" name="year" value="<?= Html::encode($year) ?>"
               class="form-control form-control-sm" style="width:100px">
        <button type="submit" class="btn btn-sm btn-primary">Показать</button>
    </form>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'name:text:Автор',
            [
                'attribute' => 'book_count',
                'label' => 'Количество книг',
            ],
        ],
    ]); ?>
</div>
