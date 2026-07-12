<?php

    function active($route)
    {
        global $currentRoute;
        return $currentRoute === $route ? 'active' : '';
    }
?>
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">

    <div class="sidebar-brand">
        <a href="<?= $app['base_url'] ?>/dashboard" class="brand-link text-decoration-none">
            <span class="brand-text">Admin Panel</span>
        </a>
    </div>

    <div class="sidebar-wrapper">

        <nav class="mt-2">

            <ul class="sidebar-menu nav nav-pills nav-sidebar flex-column">

                <li class="nav-item">
                    <a href="<?php echo $app['base_url'] ?>/dashboard" class="nav-link">
                        <i class="nav-icon bi bi-speedometer2"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?php echo $app['base_url'] ?>/users" class="nav-link">
                        <i class="nav-icon bi bi-people"></i>
                        <p>Users</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?php echo $app['base_url'] ?>/settings" class="nav-link">
                        <i class="nav-icon bi bi-gear"></i>
                        <p>Settings</p>
                    </a>
                </li>

            </ul>

        </nav>

    </div>

</aside>