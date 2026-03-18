<?php require_once __DIR__ . '/inc/bootstrap.php';
$title = 'About | HONEYBADGERZ';
$description = 'About and culture page for Honeybadgerz Wrestling Club.';
include __DIR__ . '/../inc/components/head.php';
include __DIR__ . '/../inc/components/nav.php';

hb($config, 'hero', [
    'eyebrow' => 'About / Culture',
    'headline' => 'This Isn’t for Everyone. And That’s the Point.',
    'copy' => 'Honeybadgerz is built for athletes who want to be pushed, coached, and developed the right way. We are building a room with standards, structure, and a mindset that shows up when competition gets real.',
    'pills' => ['Tough', 'Relentless', 'Together'],
    'primary_label' => 'View Programs',
    'primary_href' => 'programs.php',
    'secondary_label' => 'Meet the Coaches',
    'secondary_href' => 'coaches.php',
    'side_title' => 'Built With Purpose',
    'side_copy' => 'Not another random practice room. Not another chaotic club. Real coaching. Real expectations. Real development.',
    'side_note' => 'We are not trying to be the biggest club. We are building a strong one.',
]);

$beliefs = [
 ['title'=>'Details Win Matches','copy'=>'Position, pressure, hand fighting, and finishes separate good wrestlers from dangerous ones.'],
 ['title'=>'Consistency Beats Hype','copy'=>'We value disciplined training over random intensity. Show up. Work. Improve.'],
 ['title'=>'Pressure Builds Confidence','copy'=>'Hard practices create athletes who are ready when matches get tough.'],
 ['title'=>'Coaching Matters','copy'=>'Athletes need more than workouts. They need instruction, correction, and direction.'],
];
$who = [
 ['title'=>'Athletes We Want','bullets'=>['Athletes who want to improve','Athletes who can handle coaching','Athletes willing to work and stay consistent']],
 ['title'=>'Families We Want','bullets'=>['Families who value structure','Families who want clear communication','Families who trust a long-term development process']],
];
?>
<?php $section_title='What We Believe'; $section_subtitle='Wrestling is earned. Development is built. Nothing is given.'; include __DIR__ . '/../inc/components/section_open.php'; ?>
<?php $columns=4; $items=$beliefs; include __DIR__ . '/../inc/components/cards.php'; ?>
<?php include __DIR__ . '/../inc/components/section_close.php'; ?>
<?php $section_title='The Standard'; $section_subtitle='If you are part of Honeybadgerz, there is a standard.'; include __DIR__ . '/../inc/components/section_open.php'; ?>
<div class="split">
  <div class="panel"><h3>Athletes</h3><ul class="clean-list"><li>Show up ready to work</li><li>Respond to coaching</li><li>Compete in every position</li><li>Push the pace</li><li>Support the room</li></ul></div>
  <div class="panel"><h3>Families</h3><ul class="clean-list"><li>Value consistency</li><li>Respect the process</li><li>Communicate clearly</li><li>Trust the coaching</li><li>Support long-term growth</li></ul></div>
</div>
<?php include __DIR__ . '/../inc/components/section_close.php'; ?>
<?php $section_title='Who Belongs Here'; $section_subtitle='If your athlete wants to be pushed and developed the right way, this is the right room.'; include __DIR__ . '/../inc/components/section_open.php'; ?>
<?php $columns=2; $items=$who; include __DIR__ . '/../inc/components/cards.php'; ?>
<?php include __DIR__ . '/../inc/components/section_close.php'; ?>
<?php include __DIR__ . '/../inc/components/footer.php'; ?>
