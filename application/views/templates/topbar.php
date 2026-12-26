<nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl">
    <div class="container-fluid py-1 px-3">
        <h6 class="font-weight-bolder mb-0"><?= $title ?? 'Dashboard'; ?></h6>
        <div class="ms-auto">
            <span class="text-sm font-weight-bold">
                <?= $this->session->userdata('name'); ?>
            </span>
        </div>
    </div>
</nav>
<div class="container-fluid py-4">