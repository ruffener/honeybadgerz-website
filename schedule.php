<?php require_once __DIR__ . '/inc/bootstrap.php';
$title = 'Schedule | HONEYBADGERZ';
$description = 'Training schedule page for Honeybadgerz Wrestling Club.';
include __DIR__ . '/../inc/components/head.php';
include __DIR__ . '/../inc/components/nav.php';

hb($config, 'hero', [
    'eyebrow' => 'Schedule',
    'headline' => 'When the Work Happens.',
    'copy' => 'A serious room needs a clear schedule. Keep this page simple, direct, and easy to update as launch details become final.',
    'pills' => ['Clear times', 'Level-based lanes', 'Future DB / calendar ready'],
    'primary_label' => 'Join the Founding List',
    'primary_href' => 'registration.php',
    'secondary_label' => 'Contact Us',
    'secondary_href' => 'contact.php',
    'side_title' => 'Launch-Friendly Structure',
    'side_copy' => 'Use placeholders until your actual days and times are locked. Then swap this page to DB data or Google Calendar feed later.',
    'side_note' => 'This page is intentionally easy to edit in flat PHP first.',
]);
?>
<?php $section_title='Weekly Training Layout'; $section_subtitle='Replace these placeholders with real days, times, and locations when ready.'; include __DIR__ . '/../inc/components/section_open.php'; ?>
<div class="panel schedule-panel">
  <div class="schedule-grid">
    <div class="schedule-item"><h3>Foundation</h3><p>Mon & Wed • 6:00–7:15 PM</p><p>Great fit for new wrestlers building skill and confidence.</p></div>
    <div class="schedule-item"><h3>Development</h3><p>Tue & Thu • 6:00–7:30 PM</p><p>For wrestlers ready for more detail, pace, and accountability.</p></div>
    <div class="schedule-item"><h3>Competitive</h3><p>Mon / Tue / Thu • 7:30–9:00 PM</p><p>For experienced wrestlers and serious competitors.</p></div>
  </div>
</div>
<?php include __DIR__ . '/../inc/components/section_close.php'; ?>
<?php $section_title='What This Page Should Eventually Support'; $section_subtitle='Future-ready without overbuilding today.'; include __DIR__ . '/../inc/components/section_open.php'; ?>
<div class="card-grid cols-3">
  <article class="panel info-card"><h3>Level Filters</h3><p>Show only Foundation, Development, or Competitive sessions.</p></article>
  <article class="panel info-card"><h3>Google Calendar Sync</h3><p>Pull public training dates and event changes after launch structure is stable.</p></article>
  <article class="panel info-card"><h3>DB Components</h3><p>Store schedule blocks in the database so updates do not require touching page files.</p></article>
</div>
<?php include __DIR__ . '/../inc/components/section_close.php'; ?>
<?php include __DIR__ . '/../inc/components/footer.php'; ?>
