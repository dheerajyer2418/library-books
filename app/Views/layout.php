<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($pageTitle ?? 'Manage Library Books') ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/app.css') ?>">
</head>
<body>
    <main class="shell">
        <header class="topbar">
            <a class="brand" href="<?= site_url('books') ?>">
                <span class="brand-mark">LB</span>
                <span>
                    <strong>Library Books</strong>
                    <small>Inventory management</small>
                </span>
            </a>
            <nav>
                <a href="<?= site_url('books') ?>">Books</a>
                <a class="button button-primary" href="<?= site_url('books/new') ?>">Add Book</a>
            </nav>
        </header>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="notice success" role="status">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </main>
</body>
</html>
