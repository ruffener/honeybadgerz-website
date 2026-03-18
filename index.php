<?php require_once __DIR__ . '/inc/bootstrap.php';
$title = 'HONEYBADGERZ | Built for Wrestlers Who Refuse Average';
$description = 'Aggressive, structured, conversion-first wrestling club website starter for Honeybadgerz.';
include __DIR__ . '/../inc/components/head.php';
include __DIR__ . '/../inc/components/nav.php';

hb($config, 'hero', [
    'eyebrow' => 'Summer 2026 • Founding Season',
    'headline' => 'Built for Wrestlers Who Refuse Average.',
    'copy' => 'Honeybadgerz Wrestling Club is for athletes who want hard coaching, real development, and a room that expects more. We train with purpose, compete with edge, and build wrestlers who can handle pressure when the match gets tough.',
    'pills' => ['Foundation • Development • Competitive', '2x/week to 4x/week+', 'Tough. Relentless. Together.'],
    'trust' => 'Led by Zach Donathan and Jaimen Hood. High-level coaching. High standards. No wasted reps.',
    'side_title' => 'Why Honeybadgerz Hits Different',
    'side_copy' => 'This is a new venture built to generate real momentum fast: stronger branding, clearer structure, and a room serious families will trust.',
    'side_links' => [
        ['label' => 'See Programs', 'href' => 'programs.php'],
        ['label' => 'Meet the Coaches', 'href' => 'coaches.php'],
        ['label' => 'Check Schedule', 'href' => 'schedule.php'],
    ],
    'side_note' => 'Primary conversion right now: join the founding list. Secondary: explore programs and coaches.',
]);

$items = [
    ['title' => 'Proven Coaching', 'copy' => 'Championship experience, real teaching, and standards that do not drop when practice gets hard.'],
    ['title' => 'Serious Structure', 'copy' => 'Clear communication. Organized training. No chaos. No guesswork. No wasted time.'],
    ['title' => 'Competitive Development', 'copy' => 'From stance and motion to hand fighting, finishes, pace, and mat awareness, every detail matters.'],
    ['title' => 'Hard-Nosed Culture', 'copy' => 'We want athletes who embrace the work, respond to coaching, and raise the standard of the room.'],
];
$programs = [
    ['eyebrow' => 'Foundation', 'title' => 'Start Right.', 'tagline' => 'Build the base the right way.', 'copy' => 'For new wrestlers and early-stage athletes who need clear instruction, high reps, and a strong technical base.', 'cta' => ['label' => 'View Foundation', 'href' => 'programs.php#foundation']],
    ['eyebrow' => 'Development', 'title' => 'Close the Gap.', 'tagline' => 'This is where separation starts.', 'copy' => 'For wrestlers ready for more structure, more accountability, and more competitive growth.', 'cta' => ['label' => 'View Development', 'href' => 'programs.php#development']],
    ['eyebrow' => 'Competitive', 'title' => 'Train With Edge.', 'tagline' => 'Built for serious competitors.', 'copy' => 'For wrestlers ready to train harder, compete higher, and chase bigger goals.', 'cta' => ['label' => 'View Competitive', 'href' => 'programs.php#competitive']],
];
$coaches = [
    ['title' => 'Zach Donathan', 'tagline' => 'William Mason HS • Tiffin University • NCAA DII National Champion', 'copy' => 'Championship-level experience, technical depth, and a demanding standard that pushes wrestlers to level up.'],
    ['title' => 'Jaimen Hood', 'tagline' => 'William Mason HS • Ohio State wrestler • Academic All-Big Ten', 'copy' => 'High-level knowledge, strong communication, and a developmental approach that helps athletes improve with confidence and edge.'],
];
?>
<?php $section_title='Why Families Choose Honeybadgerz'; $section_subtitle='A lot of clubs promise improvement. We are building a room that demands it.'; include __DIR__ . '/../inc/components/section_open.php'; ?>
<?php $columns=4; $items=$items; include __DIR__ . '/../inc/components/cards.php'; ?>
<?php include __DIR__ . '/../inc/components/section_close.php'; ?>

<?php $section_title='Programs Built Around Development'; $section_subtitle='Ability, effort, and commitment matter more than age. Some younger athletes will train 4x/week or more. The standard does not move.'; include __DIR__ . '/../inc/components/section_open.php'; ?>
<?php $columns=3; $items=$programs; include __DIR__ . '/../inc/components/cards.php'; ?>
<?php include __DIR__ . '/../inc/components/section_close.php'; ?>

<?php $section_title='Credibility in the Corner'; $section_subtitle='Coaches who have done it. Coaches who can teach it.'; include __DIR__ . '/../inc/components/section_open.php'; ?>
<?php $columns=2; $items=$coaches; include __DIR__ . '/../inc/components/cards.php'; ?>
<?php include __DIR__ . '/../inc/components/section_close.php'; ?>

<?php $section_class='band'; $section_title='Ready for a Different Standard?'; $section_subtitle='Join the founding list and be first to hear when schedules, programs, and registration go live.'; include __DIR__ . '/../inc/components/section_open.php'; ?>
<div class="panel banner-cta">
  <div>
    <h2>Get in early. Set the tone.</h2>
    <p class="body-copy">The first group will define this club. Join now before the public rollout.</p>
  </div>
  <div class="inline-actions">
    <a class="btn btn-primary" href="registration.php">Join the Founding List</a>
    <a class="btn" href="contact.php">Contact Us</a>
  </div>
</div>
<?php include __DIR__ . '/../inc/components/section_close.php'; ?>

<?php include __DIR__ . '/../inc/components/footer.php'; ?>
