<aside class="sidebar-left border-right bg-white shadow" id="leftSidebar" data-simplebar>
    <a href="#" class="btn collapseSidebar toggle-btn d-lg-none text-muted ml-2 mt-3" data-toggle="toggle">
        <i class="fe fe-x"><span class="sr-only"></span></i>
    </a>
    <nav class="vertnav navbar navbar-light">
        <div class="w-100 mb-4 d-flex">
            <a class="navbar-brand mx-auto mt-2 flex-fill text-center" href="<?= base_url('admin/dashboard') ?>">
                <svg version="1.1" id="logo" class="navbar-brand-img brand-sm" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 120 120" xml:space="preserve">
                    <g>
                        <polygon class="st0" points="78,105 15,105 24,87 87,87 	" />
                        <polygon class="st0" points="96,69 33,69 42,51 105,51 	" />
                        <polygon class="st0" points="78,33 15,33 24,15 87,15 	" />
                    </g>
                </svg>
            </a>
        </div>

        <ul class="navbar-nav flex-fill w-100 mb-2">
            <?php if (!empty($sidebar_menus)): ?>
                <?php foreach ($sidebar_menus as $menu): ?>
                    
                    <?php if ($menu['is_heading'] == 1): ?>
                        </ul>
                        <p class="text-muted nav-heading mt-4 mb-1">
                            <span><?= htmlspecialchars($menu['title']) ?></span>
                        </p>
                        <ul class="navbar-nav flex-fill w-100 mb-2">

                    <?php elseif (!empty($menu['submenu'])): 
                        // Membuat ID unik untuk target collapse bootstrap agar tidak konflik
                        $target_id = preg_replace('/[^A-Za-z0-9\-]/', '', str_replace('#', '', $menu['url']));
                        if(empty($target_id)) $target_id = 'menu_' . $menu['id_sidebar'];
                    ?>
                        <li class="nav-item dropdown">
                            <a href="#<?= $target_id ?>" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle nav-link">
                                <i class="<?= htmlspecialchars($menu['icon']) ?> fe-16"></i>
                                <span class="ml-3 item-text"><?= htmlspecialchars($menu['title']) ?></span>
                            </a>
                            <ul class="collapse list-unstyled pl-4 w-100" id="<?= $target_id ?>">
                                <?php foreach ($menu['submenu'] as $sub): ?>
                                    <li class="nav-item">
                                        <a class="nav-link pl-3" href="<?= base_url($sub['url']) ?>">
                                            <span class="ml-1 item-text"><?= htmlspecialchars($sub['title']) ?></span>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </li>

                    <?php else: ?>
                        <li class="nav-item w-100">
                            <a class="nav-link" href="<?= base_url($menu['url']) ?>">
                                <i class="<?= htmlspecialchars($menu['icon']) ?> fe-16"></i>
                                <span class="ml-3 item-text"><?= htmlspecialchars($menu['title']) ?></span>
                            </a>
                        </li>
                    <?php endif; ?>

                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </nav>
</aside>