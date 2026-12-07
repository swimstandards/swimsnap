<?php $this->layout('layout', [
  'title' => 'Psych Sheets',
  'meta_title' => 'Swim Meet Psych Sheets',
  'meta_description' => 'Preview psych sheets for upcoming and recent swim meets. See seeded entries, swimmer rankings, and qualifying times.',
  'meta_canonical_url' => $base_url . '/psych-sheets'
]) ?>

<?php $this->start('page_header') ?>
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= $base_url ?>/">Home</a></li>
    <li class="breadcrumb-item active" aria-current="page">Psych Sheets</li>
  </ol>
</nav>

<h1><i class="bi bi-people-fill me-1"></i> Psych Sheets</h1>
<p>Preview seeded entries and swimmer rankings before the meet.</p>
<?php $this->end() ?>

<a href="<?= $base_url ?>/upload-data.php" class="btn btn-sm btn-primary mb-4">Upload Psych Sheets</a>


<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
  <?php foreach ($meets as $m): ?>
    <div class="col">
      <div class="card h-100 shadow-sm">
        <div class="card-body d-flex flex-column">
          <h5 class="card-title line-clamp-2">
            <a href="<?= $base_url ?>/psych-sheets/<?= $m['slug'] ?>" class="stretched-link text-decoration-none text-blue">
              <?= htmlspecialchars($m['title']) ?>
            </a>
          </h5>
          <p class="card-text mb-1"><i class="bi bi-calendar-event me-1"></i><strong>Date:</strong>
            <?= date('m/d/Y', strtotime($m['start_date'])) ?> to <?= date('m/d/Y', strtotime($m['end_date'])) ?><br>
          </p>
          <?php if (!empty($m['organization'])): ?>
            <p class="card-text mb-1"><i class="bi bi-building me-1"></i><strong>Org:</strong> <?= htmlspecialchars($m['organization']) ?></p>
          <?php endif; ?>
          <p class="card-text"><i class="bi bi-clock me-1"></i><strong>Doc Updated:</strong> <?= $m['file_datetime'] ?></p>
          <?php if (!empty($m['added_at'])): ?><p class="card-text"><strong>Added on:</strong> <?= $m['added_at'] ?></p><?php endif; ?>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>
