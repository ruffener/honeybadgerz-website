<?php require_once __DIR__ . '/inc/bootstrap.php';
$title = 'FAQ | HONEYBADGERZ';
$description = 'Frequently asked questions for Honeybadgerz Wrestling Club.';
include __DIR__ . '/../inc/components/head.php';
include __DIR__ . '/../inc/components/nav.php';

hb($config, 'hero', [
    'eyebrow' => 'FAQ',
    'headline' => 'Questions. Straight Answers.',
    'copy' => 'Everything parents and athletes need to know about Honeybadgerz Wrestling Club.',
    'pills' => ['Clear', 'Direct', 'Parent-trusting'],
    'side_title' => 'What This Page Does',
    'side_copy' => 'Removes hesitation. Handles common objections. Keeps the path to registration clean.',
]);
$items = [
 ['q'=>'Does my athlete need experience?','a'=>'No. We have tracks for beginners, developing wrestlers, and serious competitors. What matters most is willingness to learn and work.'],
 ['q'=>'How are athletes grouped?','a'=>'By ability and development level, not just age: Foundation, Development, and Competitive.'],
 ['q'=>'How often can athletes train?','a'=>'Athletes can train multiple times per week depending on level and commitment. Some will train 2x per week. Some will train 4x per week or more.'],
 ['q'=>'Is the environment intense?','a'=>'Yes — but controlled and structured. We push athletes to improve while keeping the room focused and organized.'],
 ['q'=>'When does registration open?','a'=>'Launch details and registration updates go first to families on the founding list.'],
 ['q'=>'What type of family fits best?','a'=>'Families who value structure, want clear communication, and support long-term development.'],
];
?>
<?php $section_title='FAQ'; $section_subtitle='Use this page to remove friction before families contact you.'; include __DIR__ . '/../inc/components/section_open.php'; ?>
<?php $items=$items; include __DIR__ . '/../inc/components/faq.php'; ?>
<?php include __DIR__ . '/../inc/components/section_close.php'; ?>
<?php include __DIR__ . '/../inc/components/footer.php'; ?>
