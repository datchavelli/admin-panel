<aside class="myp-sidebar">
    <div>
        <label class="nav-aside-title" for="myp-sidebar-nav" title="Skupite / Proširite bočni izbornik">
            <span>Izbornik</span>
        </label>
        <ul class="myp-nav">
        <?php
                if(isset($_SESSION['user'])):

                    foreach($navigation as $menu):
                        $requiredRoles = array_filter(explode(',',$menu['required_roles']));
                        // if(!checkAccess($requiredRoles)){ continue; }
                        ?>
                <li class="nav-item">
                    <?php 
                        $data_icon = str_replace(" ","-",$menu['naziv']);
                        ?>
                    <a href="<?= $GLOBALS['config']['base_path'].$menu['url'] ?>"  
                        class="nav-link <?php if($GLOBALS['route_info']['path'] == $menu['url']){echo 'active';} ?>" 
                        aria-current="page" 
                        data-icon="<?= $menu['naziv'] ?>" 
                        title="<?= $menu['naziv'] ?>"
                        style='--icon-data:<?= $menu['icon'] ?>' >
                        <span><?= $menu['naziv'] ?></span>
                    </a>
                </li>
                <?php 
                endforeach;
            ?>
            <?php
                 
            ?>
            <?php foreach($navigationStatic as $menu): ?>
                <li class="nav-item">
                    <a href="<?= $GLOBALS['config']['base_path'].$menu['link'] ?>" class="nav-link <?php if($GLOBALS['route_info']['path'] == $menu['link']){echo 'active';} ?>" 
                        style='--icon-data:<?= $menu['icon'] ?>'
                        aria-current="page" data-icon="<?= $menu['menu_name'] ?>" title="<?= $menu['menu_name'] ?>">
                        <span><?= $menu['menu_name'] ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
    <?php endif; ?>
        </ul>
    </div>
</aside>