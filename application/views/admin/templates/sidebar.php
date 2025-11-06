            <div class="col-md-2 px-0 sidebar">
                <div class="p-3">
                    <div class="text-white text-center mb-4">
                        <i class="bi bi-book-fill" style="font-size: 2rem;"></i>
                        <h5 class="mt-2">Perpustakaan</h5>
                        <small>Admin Panel</small>
                    </div>
                    
                    <div class="text-white-50 mb-2 px-3 small">
                        <i class="bi bi-person-circle"></i> <?= $this->session->userdata('admin_name') ?>
                    </div>

                    <nav class="nav flex-column">
                        <a class="nav-link <?= $this->uri->segment(2) == 'dashboard' ? 'active' : '' ?>" href="<?= base_url('admin/dashboard') ?>">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                        <a class="nav-link <?= $this->uri->segment(2) == 'books' ? 'active' : '' ?>" href="<?= base_url('admin/books') ?>">
                            <i class="bi bi-book"></i> Buku
                        </a>
                        <a class="nav-link <?= $this->uri->segment(2) == 'categories' ? 'active' : '' ?>" href="<?= base_url('admin/categories') ?>">
                            <i class="bi bi-tags"></i> Kategori
                        </a>
                        <a class="nav-link <?= $this->uri->segment(2) == 'members' ? 'active' : '' ?>" href="<?= base_url('admin/members') ?>">
                            <i class="bi bi-people"></i> Anggota
                        </a>
                        <a class="nav-link <?= $this->uri->segment(2) == 'borrowings' ? 'active' : '' ?>" href="<?= base_url('admin/borrowings') ?>">
                            <i class="bi bi-arrow-left-right"></i> Peminjaman
                        </a>
                        <a class="nav-link <?= $this->uri->segment(2) == 'reports' ? 'active' : '' ?>" href="<?= base_url('admin/reports/borrowings') ?>">
                            <i class="bi bi-file-earmark-text"></i> Laporan
                        </a>
                        <a class="nav-link <?= $this->uri->segment(2) == 'settings' ? 'active' : '' ?>" href="<?= base_url('admin/settings') ?>">
                            <i class="bi bi-gear"></i> Pengaturan
                        </a>
                        <hr class="text-white-50">
                        <a class="nav-link" href="<?= base_url('auth/admin_logout') ?>">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a>
                    </nav>
                </div>
            </div>

            <div class="col-md-10 main-content">
                <div class="p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="mb-0"><?= isset($title) ? $title : 'Dashboard' ?></h4>
                        <div class="text-muted">
                            <i class="bi bi-calendar"></i> <?= date('d F Y') ?>
                        </div>
                    </div>

                    <?php if ($this->session->flashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle"></i> <?= $this->session->flashdata('success') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-circle"></i> <?= $this->session->flashdata('error') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
