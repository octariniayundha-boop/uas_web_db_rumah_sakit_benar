<div id="content-wrapper" class="d-flex flex-column">

<div id="content">

<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

    <button id="sidebarToggleTop"
            class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
    </button>

    <div class="ml-auto">

        <span class="mr-4 text-gray-700">
            <i class="fas fa-calendar"></i>
            <?= date('d M Y'); ?>
        </span>

        <span class="text-gray-700">
            <i class="fas fa-user-circle"></i>
            <?= $this->session->userdata('username'); ?>
        </span>

        <a href="<?= base_url('auth/logout'); ?>"
           class="btn btn-danger btn-sm ml-3">

            <i class="fas fa-sign-out-alt"></i>
            Logout
        </a>

    </div>

</nav>