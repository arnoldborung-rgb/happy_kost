<aside class="sidenav bg-white navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4">
    <div class="sidenav-header">
        <a class="navbar-brand m-0" href="<?= base_url('dashboard'); ?>">
            <span style="font-size:22px;">🏠</span>
            <span class="ms-1 font-weight-bold" style="font-size:18px;">Happy Kost</span>
        </a>
    </div>
    <hr class="horizontal dark mt-0">
    <div class="collapse navbar-collapse w-auto">
        <ul class="navbar-nav">
            <?php foreach (get_user_menus() as $menu): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $this->uri->segment(1) == $menu['url'] ? 'active' : ''; ?>"
                       href="<?= base_url($menu['url']); ?>" style="padding-top:10px; padding-bottom:10px;">
                        <span class="me-2" style="font-size:18px;"><?= $menu['icon']; ?></span>
                        <span class="nav-link-text ms-1" style="font-size:15px;"><?= $menu['menu_name']; ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
            <li class="nav-item">
                <a class="nav-link" href="<?= base_url('auth/logout'); ?>" style="padding-top:10px; padding-bottom:10px;">
                    <span class="me-2" style="font-size:18px;">🚪</span>
                    <span class="nav-link-text ms-1" style="font-size:15px;">Logout</span>
                </a>
            </li>
        </ul>
    </div>
</aside>
<main class="main-content position-relative border-radius-lg">