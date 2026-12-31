<?php
require_once("menu_view.php");

?>
<main>
    <div id="galeria">
        <div class="options">
            <?php foreach ($array_imagenes as $value) { ?>
                <div class="option" style="background-image:url('img/<?php echo e(rawurlencode($value["nombre_imagen"])); ?>');
                     background-repeat:no-repeat; background-size:cover">
                    <div class="shadow"></div>
                    <div class="label">
                       <div class="info">
                          <div class="main"><?php echo e($value["titulo"]); ?></div>
                          <div class="sub"><?php echo e($value["lugar"]); ?></div>
                       </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</main>
