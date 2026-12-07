<?php $this->layout('layout', [
  'title' => $meet_name,
  'meta_title' => $meet_name . ' (' . $meet_start_date . ')',
  'meta_description' => 'Meet information and documents for ' . $meet_name,
  'meta_canonical_url' => $base_url . '/meet/' . $meet_slug
]) ?>

<?php $this->start('page_header') ?>
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= $base_url ?>/">Home</a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($meet_name) ?></li>
  </ol>
</nav>

<h1><?= htmlspecialchars($meet_name) ?></h1>
<p>
  <?= date('F j, Y', strtotime($meet_start_date)) ?>
  <?php if (!empty($meet_end_date) && $meet_end_date !== $meet_start_date): ?>
    to <?= date('F j, Y', strtotime($meet_end_date)) ?>
  <?php endif; ?>
</p>
<?php $this->end() ?>

<?php
$grouped = ['events' => [], 'psych_sheets' => [], 'heat_sheets' => [], 'results' => []];
foreach ($meet_docs as $doc) {
  if (isset($grouped[$doc['type']])) {
    $grouped[$doc['type']][] = $doc;
  }
}

function renderSection($label, $type, $docs, $base_url, $emptyText = 'Not available')
{
  // Icon mapping
  $icons = [
    'events' => 'calendar3',
    'psych_sheets' => 'people-fill',
    'heat_sheets' => 'layout-three-columns',
    'results' => 'clipboard-check'
  ];

  $uploadPath = ($type === 'events') ? 'upload-file.php' : 'upload-data.php';
  $icon = $icons[$type] ?? 'file-earmark';

  echo '<section class="card h-100">';
  echo "<h2 class=\"card-header h5\"><i class=\"bi bi-{$icon} me-2\" aria-hidden=\"true\"></i>$label</h2>";
  echo '<div class="card-body">';

  if (!empty($docs)) {
    foreach ($docs as $doc) {
      $meetName = htmlspecialchars($doc['meet_name'] ?? '');
      $sheetName = htmlspecialchars(trim($doc['sheet_name'] ?? ''));
      $displayTitle = $sheetName ? "$meetName — $sheetName" : $meetName;

      $org = htmlspecialchars($doc['venue'] ?? $doc['organization'] ?? '');
      $fileUpdated = $doc['file_datetime'] ?? '';
      $timeFormatted = smartFormatDate($fileUpdated);
      $addedOn = format_metadata_datetime($doc['added_at'] ?? null);

      $slugType = str_replace('_', '-', $type);
      $link = "{$base_url}/{$slugType}/{$doc['slug']}";

      echo "<a href=\"$link\" class=\"list-clickable text-decoration-none text-body d-flex align-items-center gap-2 py-2 border-bottom\">";
      echo '<i class="bi bi-link-45deg text-primary"></i>';
      echo "<div>$displayTitle";
      if ($org || $timeFormatted || $addedOn) {
        echo " <span class=\"text-muted small\">• ";
        if ($org) echo "$org";
        if ($org && ($timeFormatted || $addedOn)) echo " — ";
        if ($timeFormatted) echo "Doc Updated $timeFormatted";
        if ($timeFormatted && $addedOn) echo " · ";
        if ($addedOn) echo "Added at $addedOn";
        echo "</span>";
      }
      echo '</div>';
      echo "</a>";
    }
  } else {
    // Empty state with small upload link
    echo "<div class=\"text-muted\">$emptyText.";
    echo "<a href=\"{$base_url}/$uploadPath\" class=\"text-muted small text-decoration-none ms-2\">";
    echo "<i class=\"bi bi-upload me-1\"></i>Upload</a></div>";
  }
  echo '</div></section>';
}
?>

<div class="row row-cols-1 row-cols-md-2 g-3">
  <div class="col"><?php renderSection('Event Schedule', 'events', $grouped['events'], $base_url) ?></div>
  <div class="col"><?php renderSection('Psych Sheet', 'psych_sheets', $grouped['psych_sheets'], $base_url) ?></div>
  <div class="col"><?php renderSection('Heat Sheets', 'heat_sheets', $grouped['heat_sheets'], $base_url) ?></div>
  <div class="col"><?php renderSection('Results', 'results', $grouped['results'], $base_url) ?></div>
</div>
