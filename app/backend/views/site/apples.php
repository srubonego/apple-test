<?php

/** @var yii\web\View $this */

use yii\helpers\Url;

$this->title = 'Apples';
?>
<div class="site-index">

    <div class="body-content">
        <div class="row">
            <button onclick="window.location = '<?= Url::to(['site/apples', 'add-new' => 1]) ?>';">Новые яблоки</button>
        </div>
        <div class="row">
            <table class="table table-striped table-hover" border="1">
                <tr>
                    <td>Id</td>
                    <td>Color</td>
                    <td>Hitpoints</td>
                    <td>Created</td>
                    <td>Dropped</td>
                    <td>Status</td>
                    <td></td>
                    <td></td>
                </tr>
            <?php
                foreach ($apples as $key => $apple) {
                    echo "<tr data-id='{$apple->id}'>";
                    echo "<td>{$apple->id}</td>";
                    echo "<td>{$apple->color}</td>";
                    echo "<td><span class='hitpoints'>{$apple->hitpoints}</span></td>";
                    echo "<td>" . (!is_null($apple->created_at) ? date('d.m.Y H:i:s', $apple->created_at) : 'не задана') . "</td>";
                    echo "<td><span class='dropped_at'>" . (!is_null($apple->dropped_at) ? date('d.m.Y H:i:s', $apple->dropped_at) : 'не задана') . "</span></td>";
                    echo "<td><span class='status'>{$apple->status}</span></td>";
                    echo "<td><button class='btn-drop'>Уронить</button></td>";
                    echo "<td><input type='number' value='10' min='1' max='{$apple->hitpoints}' class='input-eat'/><button class='btn-eat'>Скушать</button></td>";
                    echo "</tr>";
                }
            ?>
            </table>

    </div>
</div>

<?php
    $js = <<<JS
            $('.btn-eat').on('click', function(){
                const that = $(this);
                const id = $(this).closest('tr').data('id');
                const bite = $(this).closest('tr').find('.input-eat').val();
                $.ajax({
                    url: 'index.php?r=site/eat',
                    data: {id: id, bite:bite},
                    type: 'GET',
                    success: function(res){
                        console.log(res);
                        that.closest('tr').find('.status').html(res.status);
                        that.closest('tr').find('.hitpoints').html(res.hitpoints);
                    },
                    error: function(res){
                        console.log(res);
                    }
                });
            });
            $('.btn-drop').on('click', function(){
                const that = $(this);
                const id = $(this).closest('tr').data('id');
                $.ajax({
                    url: 'index.php?r=site/drop',
                    data: {id: id},
                    type: 'GET',
                    success: function(res){
                        console.log(res.status);
                        that.closest('tr').find('.status').html(res.status);
                        that.closest('tr').find('.dropped_at').html(res.dropped_at);
                    },
                    error: function(res){
                        console.log(res);
                    }
                });
            });
    JS;

    $this->registerJs($js,$this::POS_READY);

 ?>