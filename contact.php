<?php require_once __DIR__ . '/inc/bootstrap.php';
$title = 'Contact | HONEYBADGERZ';
$description = 'Contact page for Honeybadgerz Wrestling Club.';
include __DIR__ . '/../inc/components/head.php';
include __DIR__ . '/../inc/components/nav.php';

hb($config, 'hero', [
    'eyebrow' => 'Contact',
    'headline' => 'Reach Out. We’ll Get Back Fast.',
    'copy' => 'Questions about programs, schedule, or fit? Start here. Keep it clean and easy for families to take the next step.',
    'pills' => ['Email', 'Phone', 'Inquiry form'],
    'side_title' => 'Club Contact Details',
    'side_copy' => $config['site']['email'] . ' • ' . $config['site']['phone'] . ' • ' . $config['site']['location'],
    'side_note' => 'Later: add spam protection + DB logging + autoresponder.',
]);
?>
<?php $section_title='Contact Form'; $section_subtitle='This is the page version. A modal can still be added later.'; include __DIR__ . '/../inc/components/section_open.php'; ?>
<form class="panel form-grid" method="post" action="#">
  <div><label>Name</label><input type="text" name="name"></div>
  <div><label>Email</label><input type="email" name="email"></div>
  <div class="full"><label>Message</label><textarea name="message"></textarea></div>
  <div class="full inline-actions"><button class="btn btn-primary" type="submit">Send Message</button><a class="btn" href="mailto:<?= e($config['site']['email']) ?>">Email Instead</a></div>
</form>
<?php include __DIR__ . '/../inc/components/section_close.php'; ?>
<?php include __DIR__ . '/../inc/components/footer.php'; ?>
