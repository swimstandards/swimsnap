<?php
$meet_title = $meet_info['meet_name'] ?? 'Psych Sheet';
$start = $meet_info['meet_start_date'] ?? '';
$end = $meet_info['meet_end_date'] ?? '';
$date = $meet_info['meet_date'] ?? '';
if ($start && $end) {
  $date = date('M j, Y', strtotime($start));
  if ($start !== $end) {
    $date .= ' – ' . date('M j, Y', strtotime($end));
  }
}
$location = ($meet_info['venue'] ?? '') ?: ($meet_info['organization'] ?? '');
$this->layout('layout', [
  'title' => $meet_title,
  'meta_title' => $meet_title . ' – Psych Sheet',
  'meta_description' => 'View the psych sheet for ' . $meet_title . ', including seeded entries and swimmer rankings before the competition begins.',
  'meta_canonical_url' => $base_url . '/psych-sheets/' . $slug,
  'fluid_content' => true,
]);
?>

<?php $this->start('head') ?>
<link rel="stylesheet" href="<?= $this->e($base_url) ?>/css/psych-sheet.css?<?= rawurlencode($build_version) ?>">
<?php $this->end() ?>

<div class="psych-sheet" id="psych-sheet">
  <header class="site-hero psych-hero">
    <div class="site-shell">
      <nav class="psych-breadcrumb" aria-label="Breadcrumb">
        <a href="<?= $this->e($base_url) ?>/">Home</a>
        <span aria-hidden="true">/</span>
        <a href="<?= $this->e($base_url) ?>/psych-sheets">Psych Sheets</a>
      </nav>
      <p class="psych-meet-name"><?= $this->e($meet_title) ?></p>
      <h1>Psych sheets<span>.</span></h1>
      <?php if ($date || $location): ?>
        <p class="psych-meet-date"><?= $this->e(implode(' · ', array_filter([$date, $location]))) ?></p>
      <?php endif; ?>
    </div>
  </header>

  <div class="site-shell psych-content">
    <div class="psych-controls">
      <label class="psych-search">Search entries
        <input id="psych-search" type="search" placeholder="Event, swimmer or team" autocomplete="off">
      </label>
      <label>Gender
        <select id="psych-division"><option value="">All genders</option></select>
      </label>
      <label>Event
        <select id="psych-event"><option value="">All events</option></select>
      </label>
    </div>
    <p class="psych-status" id="psych-status" role="status"></p>
    <div id="psych-events"></div>
    <noscript><p>Enable JavaScript to browse the seeded entries.</p></noscript>

    <details class="psych-document">
      <summary>Document details and sharing</summary>
      <?php include __DIR__ . '/shared/meta-block.php' ?>
      <?php include __DIR__ . '/shared/note-report-block.php' ?>
      <?php
      $export_type = 'psych_sheets';
      $export_data = ['events' => $parsed_events];
      include __DIR__ . '/shared/export-json-block.php';
      ?>
      <a href="<?= $this->e($base_url) ?>/raw-file.php?type=psych-sheets&amp;slug=<?= rawurlencode($slug) ?>" target="_blank" rel="noopener">View raw file</a>
    </details>
  </div>
</div>

<?php $this->start('scripts') ?>
<script src="<?= $this->e($base_url) ?>/js/psych-sheet.js?<?= rawurlencode($build_version) ?>" defer></script>
<?php $this->end() ?>
