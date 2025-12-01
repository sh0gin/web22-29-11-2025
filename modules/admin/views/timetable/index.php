<?php

use app\models\Direction;
use app\models\Timetable;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\ListView;
use yii\widgets\Pjax;
/** @var yii\web\View $this */
/** @var app\modules\admin\models\TimetableSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Рейсы';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="timetable-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Создать новые рейсы', ['create'], ['class' => 'btn btn-success', 'data-method' => 'post']) ?>
    </p>


    <?= GridView::widget([
    'dataProvider' => $dataProvider,
    'columns' => [
        [
            'attribute' => 'Направление',
            'format' => 'raw',
            'filter' => fn() => Direction::getDirecton(),
            'value' => fn ($model) => $model->direction->title,
        ],
        [
            'attribute' => 'date_start',
            'filter' => false,
            'value' => fn ($model) => $model->date_start,
        ],
        [
            'attribute' => 'date_end',
            'filter' => false,
            'value' => fn ($model) => $model->date_end,
        ],
        [
            'attribute' => 'Действия',
            'format' => 'html',
            'value' => fn ($model) => Html::a("Просмотр", ['view', 'id' => $model->id], ['class' => 'btn btn-success']),
        ],
        ]]
        ) 
       
    ?>


</div>
