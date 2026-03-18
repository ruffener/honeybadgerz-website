<?php require_once __DIR__ . '/inc/bootstrap.php';
$title = 'Programs | HONEYBADGERZ';
$description = 'Level-based wrestling club programs for Honeybadgerz.';
include __DIR__ . '/../inc/components/head.php';
include __DIR__ . '/../inc/components/nav.php';

hb($config, 'hero', [
    'eyebrow' => 'Programs',
    'headline' => 'Find Your Level. Earn Your Next One.',
    'copy' => 'Honeybadgerz programs are built around ability, effort, and commitment — not just age. Whether you are just starting or already competing at a high level, there is a place for you in the room.',
    'pills' => ['Foundation', 'Development', 'Competitive'],
    'side_title' => 'Level-Based. Performance-Driven.',
    'side_copy' => 'Some younger athletes train at a higher level. Some older athletes need a stronger base. That is how real development works.',
    'side_note' => 'Athletes move forward by improving skill, handling pressure, and showing consistency.',
]);
?>
<?php $section_title='Program Tracks'; $section_subtitle='Three lanes. One standard.'; include __DIR__ . '/../inc/components/section_open.php'; ?>
<div class="card-grid cols-3">
  <article class="panel info-card" id="foundation"><p class="card-eyebrow">Foundation</p><h3>Start Right.</h3><p class="card-tagline">Build it the right way.</p><p>For new wrestlers and early-stage athletes building stance, motion, balance, basic attacks, defense, and mat awareness.</p><ul class="clean-list"><li>Structured, high-energy instruction</li><li>Every rep coached</li><li>Listen. Learn. Work.</li></ul></article>
  <article class="panel info-card" id="development"><p class="card-eyebrow">Development</p><h3>Close the Gap.</h3><p class="card-tagline">This is where wrestlers separate.</p><p>For athletes with a base who are ready for more structure, more accountability, and more competitive growth.</p><ul class="clean-list"><li>Setups and hand fighting</li><li>Match awareness and pace</li><li>Effort. Focus. Coachability.</li></ul></article>
  <article class="panel info-card" id="competitive"><p class="card-eyebrow">Competitive</p><h3>Train With Edge.</h3><p class="card-tagline">Built for serious competitors.</p><p>For experienced wrestlers ready for advanced technique, situational pressure, live goes, and real accountability.</p><ul class="clean-list"><li>Chain wrestling and pressure</li><li>Live match simulation</li><li>Consistency. Discipline. Accountability.</li></ul></article>
</div>
<?php include __DIR__ . '/../inc/components/section_close.php'; ?>
<?php $section_title='Training Frequency'; $section_subtitle='Train at your pace. Earn your results.'; include __DIR__ . '/../inc/components/section_open.php'; ?>
<div class="panel body-copy">Athletes can train multiple times per week based on commitment, level, and goals. Some will train 2x/week. Some will train 4x/week or more. More time in the room means more development — if the work is done right.</div>
<?php include __DIR__ . '/../inc/components/section_close.php'; ?>
<?php $section_title='No Wasted Time'; $section_subtitle='Every session is built with purpose.'; include __DIR__ . '/../inc/components/section_open.php'; ?>
<div class="table-like">
  <div class="table-row"><strong>Warm-Up</strong><span>Movement prep that actually prepares athletes to wrestle, not filler.</span></div>
  <div class="table-row"><strong>Technical</strong><span>Clear instruction, real correction, and detail-first teaching.</span></div>
  <div class="table-row"><strong>Drill Flow</strong><span>Progressive reps that build reactions, timing, and confidence.</span></div>
  <div class="table-row"><strong>Live Work</strong><span>Situational and live wrestling that tests what was taught.</span></div>
  <div class="table-row"><strong>Review</strong><span>Coaching points that reinforce the day’s standard.</span></div>
</div>
<?php include __DIR__ . '/../inc/components/section_close.php'; ?>
<?php include __DIR__ . '/../inc/components/footer.php'; ?>
