<?php require_once __DIR__ . '/inc/bootstrap.php';
$title = 'Coaches | HONEYBADGERZ';
$description = 'Coach bios for Honeybadgerz Wrestling Club.';
include __DIR__ . '/../inc/components/head.php';
include __DIR__ . '/../inc/components/nav.php';

hb($config, 'hero', [
    'eyebrow' => 'Coaches',
    'headline' => 'Coaches Who’ve Done It. Coaches Who Teach It.',
    'copy' => 'Honeybadgerz is built on real experience, strong teaching, and a commitment to developing wrestlers the right way.',
    'pills' => ['Credibility', 'Teaching', 'Standards'],
    'side_title' => 'Coaching That Actually Develops Wrestlers',
    'side_copy' => 'We do not just run workouts. We teach details, correct mistakes, build habits, and push athletes to improve.',
    'side_note' => 'Aggressive tone on the front end. Parent-trusting clarity underneath it.',
]);
$items = [
 ['title'=>'Zach Donathan','tagline'=>'William Mason HS • Tiffin University • NCAA Division II National Champion • G-MAC Wrestler of the Year','copy'=>'Zach brings championship-level experience and a standard that does not drop when things get hard. His coaching is built on discipline, technical precision, and getting athletes ready to compete when it matters.'],
 ['title'=>'Jaimen Hood','tagline'=>'William Mason HS • Ohio State University wrestler • Academic All-Big Ten • OSU Scholar-Athlete','copy'=>'Jaimen brings high-level experience, strong communication, and a clear developmental approach. He knows how to push athletes while helping them build confidence, skill, and composure.'],
 ['title'=>'Donathan (Brother)','tagline'=>'Technical and developmental coaching presence','copy'=>'Hands-on coaching style focused on fundamentals, consistency, and helping athletes build a strong base for long-term growth. Replace with confirmed first name and credentials when ready.'],
];
?>
<?php $section_title='Coaching Staff'; $section_subtitle='Different backgrounds. Same mission: build disciplined, dangerous competitors.'; include __DIR__ . '/../inc/components/section_open.php'; ?>
<?php $columns=3; $items=$items; include __DIR__ . '/../inc/components/cards.php'; ?>
<?php include __DIR__ . '/../inc/components/section_close.php'; ?>
<?php $section_title='What Athletes and Families Can Expect'; $section_subtitle='High standards in the room. Clear communication outside it.'; include __DIR__ . '/../inc/components/section_open.php'; ?>
<div class="split">
  <div class="panel"><h3>Athletes</h3><ul class="clean-list"><li>Clear instruction</li><li>Real-time correction</li><li>High expectations</li><li>Competitive environment</li></ul></div>
  <div class="panel"><h3>Families</h3><ul class="clean-list"><li>Organized practices</li><li>Consistent communication</li><li>Structured program</li><li>Positive but demanding environment</li></ul></div>
</div>
<?php include __DIR__ . '/../inc/components/section_close.php'; ?>
<?php include __DIR__ . '/../inc/components/footer.php'; ?>
