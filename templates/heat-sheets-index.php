<?php $this->layout('layout', [
  'title' => 'Heat Sheets',
  'meta_title' => 'Swim Meet Heat Sheets',
  'meta_description' => 'Browse heat sheets for recent swim meets. View lane assignments, heat numbers, and swimmer placements.',
  'meta_canonical_url' => $base_url . '/heat-sheets'
]) ?>

<?php $this->start('page_header') ?>
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= $base_url ?>/">Home</a></li>
    <li class="breadcrumb-item active" aria-current="page">Heat Sheets</li>
  </ol>
</nav>

<h1><i class="bi bi-list-ol me-1"></i> Heat Sheets</h1>
<p>See lane assignments and heats once the meet is underway.</p>
<?php $this->end() ?>

<a href="<?= $base_url ?>/upload-data.php" class="btn btn-sm btn-primary mb-4">Upload Meet Document</a>

<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
  <?php foreach ($meets as $m): ?>
    <div class="col">
      <div class="card h-100 shadow-sm">
        <div class="card-body d-flex flex-column">
          <h5 class="card-title mb-1">
            <a href="<?= $base_url ?>/heat-sheets/<?= $m['slug'] ?>" class="stretched-link text-decoration-none text-blue">
              <?= htmlspecialchars($m['sheet_name']) ?>
            </a>
          </h5>
          <p class="card-subtitle text-muted mb-2"><?= htmlspecialchars($m['meet_name']) ?></p>
          <p class="card-text mb-1"><i class="bi bi-calendar-event me-1"></i><strong>Date:</strong>
            <?php if (!empty($m['meet_start_date']) && !empty($m['meet_end_date'])): ?>
              <?= date('m/d/Y', strtotime($m['meet_start_date'])) ?> to <?= date('m/d/Y', strtotime($m['meet_end_date'])) ?><br>
            <?php else: ?>
              <?= htmlspecialchars($m['meet_date'] ?? '') ?><br>
            <?php endif; ?>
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
