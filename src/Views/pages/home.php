<p>Dobrodošli na admin panel vašeg sajta. Izaberite iz menija koji segment podataka na sajtu želite da administrirate.</p>
	<ul class="myp-main-nav">
		<?php
		if(isset($_SESSION['user'])):
			foreach($navigation as $menu):
				$requiredRoles = array_filter(explode(',',$menu['required_roles']));
                ?>
		<li class="nav-item">
			<a href="<?= $GLOBALS['config']['base_path'].$menu['url'] ?>"
			style='--icon-data:<?= $menu['icon'] ?>' 
			class="nav-main-link" aria-current="page" 
			data-icon="<?= $menu['naziv'] ?>">
				<span><?= $menu['naziv'] ?></span>
			</a>
		</li>
		<?php 
			endforeach;
		endif;
                ?>
		
	</ul>