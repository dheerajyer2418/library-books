<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<?php $pageTitle = 'List of Books'; ?>

<section class="hero">
    <div>
        <p class="eyebrow">Catalog desk</p>
        <h1>List of Books</h1>
        <p class="lede">Create, review, update, and remove book records from the library inventory.</p>
    </div>
    <a class="button button-primary" href="<?= site_url('books/new') ?>">Add Book</a>
</section>

<section class="panel">
    <?php if ($books === []): ?>
        <div class="empty-state">
            <h2>No books yet</h2>
            <p>Add the first book record to start the inventory.</p>
            <a class="button button-primary" href="<?= site_url('books/new') ?>">Add Book</a>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Genre</th>
                        <th>Publication Year</th>
                        <th class="actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($books as $book): ?>
                        <tr>
                            <td>
                                <strong><?= esc($book['title']) ?></strong>
                            </td>
                            <td><?= esc($book['author']) ?></td>
                            <td><?= esc($book['genre'] ?: 'Unspecified') ?></td>
                            <td><?= esc($book['publication_year']) ?></td>
                            <td class="actions">
                                <a class="button button-secondary" href="<?= site_url('books/' . $book['id'] . '/edit') ?>">Edit</a>
                                <form action="<?= site_url('books/' . $book['id'] . '/delete') ?>" method="post" onsubmit="return confirm('Are you sure you want to delete this book record?');">
                                    <?= csrf_field() ?>
                                    <button class="button button-danger" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
