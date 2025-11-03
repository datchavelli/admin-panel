<?php if (!empty($modals)): ?>
    <?php  foreach ($modals as $modal): ?>
        <div class="modal fade" id="dynamicModal<?= $modal['modal_id'] ?>" data-id="<?= $modal['modal_id'] ?>" tabindex="-1" aria-labelledby="dynamicModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="dynamicModalLabel"><?= htmlspecialchars($modal['title']) ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <?= ($modal['body']) ?>
                    </div>
                    <div class="modal-footer">
                        <?= $modal['footer'] ?>
                    </div>
                </div>
            </div>
        </div>
    <?php  endforeach; ?>
<?php  endif; ?>
