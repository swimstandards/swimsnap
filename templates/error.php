<?php $this->layout('layout', ['title' => 'Error']) ?>

<?php $this->start('page_header') ?>
<h1>Page not found</h1>
<?php $this->end() ?>

<div class="alert alert-danger">
  <p class="mb-0"><?= $message ?? 'The page you are looking for could not be found.' ?></p>
</div>

<p>
  <a href="<?= $base_url ?>/" class="btn btn-sm btn-secondary mt-2">Back to Home</a>
</p>