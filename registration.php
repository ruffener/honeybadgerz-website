<?php require_once __DIR__ . '/inc/bootstrap.php';
$title = 'Registration | HONEYBADGERZ';
$description = 'Founding list registration page for Honeybadgerz Wrestling Club.';
include __DIR__ . '/../inc/components/head.php';
include __DIR__ . '/../inc/components/nav.php';

hb($config, 'hero', [
    'eyebrow' => 'Registration',
    'headline' => 'Get in the Room.',
    'copy' => 'Honeybadgerz launches Summer 2026. Join the founding list to get early access to registration, program details, and training schedules.',
    'pills' => ['Founding list', 'Priority updates', 'Conversion-first'],
    'side_title' => 'Why Join Now',
    'side_copy' => 'The first group will set the tone for this club. Families on the founding list get early access before the public release.',
    'side_note' => 'Later: wire this form to DB + email. For now, the structure is ready.',
]);
?>
<?php $section_title='Founding List Form'; $section_subtitle='Keep it simple. Capture the lead. Follow up fast.'; include __DIR__ . '/../inc/components/section_open.php'; ?>
<form class="panel form-grid" method="post" action="#">
  <div><label>Athlete First Name</label><input type="text" name="athlete_first"></div>
  <div><label>Athlete Last Name</label><input type="text" name="athlete_last"></div>
  <div><label>Age</label><input type="text" name="age"></div>
  <div><label>Grade</label><input type="text" name="grade"></div>
  <div><label>Parent Name</label><input type="text" name="parent_name"></div>
  <div><label>Email</label><input type="email" name="email"></div>
  <div><label>Phone</label><input type="text" name="phone"></div>
  <div><label>Current School</label><input type="text" name="school"></div>
  <div><label>Interest Level</label><select name="level"><option>Foundation</option><option>Development</option><option>Competitive</option></select></div>
  <div><label>Training Intent</label><select name="training_intent"><option>2x / week</option><option>3x / week</option><option>4x / week+</option></select></div>
  <div class="full"><label>Questions / Notes</label><textarea name="notes"></textarea></div>
  <div class="full inline-actions"><button class="btn btn-primary" type="submit">Join the Founding List</button><span class="body-copy">Wire this to DB or email handler next.</span></div>
</form>
<?php include __DIR__ . '/../inc/components/section_close.php'; ?>
<?php include __DIR__ . '/../inc/components/footer.php'; ?>
