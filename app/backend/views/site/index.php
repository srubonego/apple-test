<?php

/** @var yii\web\View $this */

use yii\helpers\Url;

$this->title = 'My Yii Application';
?>
<div class="site-index">
    <div class="body-content">

        <div class="row">
            <?php if (!Yii::$app->user->isGuest) : ?>
            <a href="<?= Url::to(['site/apples']) ?>">Apples</a>
            <?php endif; ?>
        </div>

    </div>
</div>
