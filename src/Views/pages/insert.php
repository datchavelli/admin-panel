<?php   
    $status = true;
?>
<div class="myp-container">
    <div class="content-settings">
      <div class="top-left">
        <button class='btn btn-primary btn-outline <?= ($status) ? "" : "disabled" ?>' data-guid="<?= (isset($guid)) ? $guid : "" ?>" id='closeButton' <?= ($status) ? "" : "disabled" ?> data-isavailable="<?= ($status) ? "true" : "false" ?>" data-type='bulk' data-table='<?= $getImportTable ?>' title="Sačuvaj stavke na sajtu"><i class="ri-save-line"></i></button>
      </div>
      <div class="top-right">
      </div>
    </div>
</div>