<?php
    if($GLOBALS['route_info']['data_type'] == "list"):
?>
            <input type='hidden' id='admin_type' value='<?= $GLOBALS['route_info']['data_type'] ?>' >
            <input type='hidden' id='admin_panel_id' value='<?= $GLOBALS['route_info']['id_panel'] ?>' >
            <input type='hidden' id='admin_panel_url' value='<?= $GLOBALS['route_info']['path'] ?>' >
			<input type="hidden" id="actionsAll" value="<?= implode(',',$GLOBALS['route_info']['actions']) ?>">
			<div class="content-settings">
				<div class="top-left update-changes">
					<?php if(in_array("plain",$GLOBALS['route_info']['actions'])): ?>
						<button data-action='update-plain' class='btn btn-secondary btn-md updatePlain' id='update-plain' title='Primeni izvršene promene'><i class="ri-upload-cloud-2-line"></i> Ažuriraj sajt</button>
					<?php endif; if(in_array("insert",$GLOBALS['route_info']['actions'])): ?>
						<button class="btn btn-primary btn-outline" id="addNewAdmin" data-bs-target="#dynamicModal2"  data-modal-title="Dodaj stavku" data-type="insert" data-bs-toggle="modal" title="Dodaj novi element" ><i class="ri-add-line"></i></button>
					<?php endif; if(in_array("bulk",$GLOBALS['route_info']['actions'])): ?>
						<a class="btn btn-primary btn-outline" id='addNewElements' data-bs-target="#dynamicModal3"  data-modal-title="Dodaj nove stavke" data-type="bulk" data-bs-toggle="modal" title="Dodaj nove stavke"><i class="ri-upload-2-line"></i></a>
					<?php endif; ?>
					<button data-action='refresh' class='btn btn-secondary btn-md ' id='reload-table' title='Osveži Tabelu'><i class="ri-refresh-line"></i></button>
				</div>
				<div class="top-right myp-top-multiselected hideit">
					<?php if(in_array("bulk-update",$GLOBALS['route_info']['actions'])): ?>
					<button data-action='bulk-change' data-table='<?= $GLOBALS['route_info']['table'] ?>' class="btn btn-sm btn-secondary bulkAction"><span>Izmeni odabrane</span> <i class="ri-edit-line"></i></button>
					<?php endif; if(in_array("bulk-delete",$GLOBALS['route_info']['actions'])): ?>
						<button data-action='bulk-delete' class="btn btn-sm btn-secondary btn-outline bulkAction"><span>Obriši odabrane</span> <i class="ri-delete-bin-line"></i></button>
					<?php endif; ?>
				</div>
			</div>

		<?php 
			//! Filteri za Admin-Panel
		
		?>
		<div class="mt-lg-auto p1">
			<table class="table table-striped" id='dataTable'>
				<thead class="table-primary">
					<tr>
						<th scope='col'><input type='checkbox' class='checkAll' id='checkAll' value='' > </th>
						<?php foreach($headers as $header): ?>
							<?php if(isset($header['show_in_table']) && $header['show_in_table'] == "false"){ continue;} ?>
							<th scope="col"><?= (isset($header['opis'])) ? mb_strtoupper($header['opis'],'utf8') : mb_strtoupper($header['polje'],'utf8') ?></th>
						<?php endforeach; ?>
						<th scope="col" class="edit">Opcije</th>
					</tr>
				</thead>
				<tbody>
				</tbody>
			</table>
		</div>
<?php endif; ?>