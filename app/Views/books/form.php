<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<?php
    $pageTitle = $title;
    $field = static fn (string $name) => old($name, $book[$name] ?? '');
?>

<section class="hero compact">
    <div>
        <p class="eyebrow">Book record</p>
        <h1><?= esc($title) ?></h1>
        <p class="lede">Title, author, and publication year are required. Genre is optional.</p>
    </div>
</section>

<?php if ($errors !== []): ?>
    <div class="notice error" role="alert">
        <strong>Please fix the highlighted fields.</strong>
    </div>
<?php endif; ?>

<section class="panel form-panel">
    <form action="<?= esc($action) ?>" method="post" novalidate>
        <?= csrf_field() ?>

        <label for="title">Book Title</label>
        <input id="title" name="title" type="text" value="<?= esc($field('title')) ?>" required>
        <?php if (isset($errors['title'])): ?>
            <p class="field-error"><?= esc($errors['title']) ?></p>
        <?php endif; ?>

        <label for="author">Author</label>
        <input id="author" name="author" type="text" value="<?= esc($field('author')) ?>" required>
        <?php if (isset($errors['author'])): ?>
            <p class="field-error"><?= esc($errors['author']) ?></p>
        <?php endif; ?>

        <label for="genre">Genre</label>
        <input id="genre" name="genre" type="text" value="<?= esc($field('genre')) ?>">
        <?php if (isset($errors['genre'])): ?>
            <p class="field-error"><?= esc($errors['genre']) ?></p>
        <?php endif; ?>

        <label for="publication_year">Publication Year</label>
        <input id="publication_year" name="publication_year" type="number" min="1000" max="2100" value="<?= esc($field('publication_year')) ?>" required>
        <?php if (isset($errors['publication_year'])): ?>
            <p class="field-error"><?= esc($errors['publication_year']) ?></p>
        <?php endif; ?>

        <div class="form-actions">
            <a class="button button-secondary" href="<?= site_url('books') ?>">Cancel</a>
            <button class="button button-primary" type="submit"><?= esc($buttonLabel) ?></button>
        </div>
    </form>
</section>
<?= $this->endSection() ?>
