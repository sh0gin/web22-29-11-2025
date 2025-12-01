<?php

use app\models\DocType;
?>
<div class="border m-1 p-1 bg-secondary-subtle">
    <?php if ($model->passport_another) { ?>
    <div>
        Тип документа: <?= DocType::getTitleId($model->passport_type_id) ?>
    </div>
    <?php } else { ?>
    <div>
        Тип документа: <?= $model->passport_another ?>
    </div>
    <?php } ?>
    <div>
        Номер документа: <?= $model->passport_number ?>
    </div>
    <div>
        Действителен до: <?= $model->passport_expire ?>
    </div>
    <div>
        Статус документа: <span class="<?= $model->passport_expire >= date("Y-m-d") ? "bg-success" : "bg-danger" ?>"><?= $model->passport_expire >= date("Y-m-d") ? "Действителен" : "Просрочен"  ?></span>
    </div>
</div>