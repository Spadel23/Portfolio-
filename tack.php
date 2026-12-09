<?php
// name-attributen i kontakt.html motsvarar nycklarna i $_POST.
// Avvisa arrayvärden och kontrollera indata även på servern.
function field($key) {
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}
function e($value) {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
$name = field('name');
$email = field('email');
$topic = field('topic');
$sender = field('sender');
$message = field('message');
$topics = ['samarbete' => 'Samarbete', 'praktik' => 'Praktik', 'fraga' => 'Fråga om ett projekt'];
$senders = ['privatperson' => 'Privatperson', 'organisation' => 'Förening eller organisation'];
$posted = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
$errors = [];
if ($posted) {
    if ($name === '' || strlen($name) > 400) $errors[] = 'Ange ett namn med högst 100 tecken.';
    if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Ange en giltig e-postadress.';
    if (!isset($topics[$topic])) $errors[] = 'Välj ett giltigt ämne.';
    if (!isset($senders[$sender])) $errors[] = 'Välj vem som kontaktar mig.';
    if ($message === '' || strlen($message) > 12000) $errors[] = 'Skriv ett meddelande med högst 3 000 tecken.';
}
?>
<!DOCTYPE html>
<html lang="sv">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Svar från kontaktformuläret | Lina Ek</title>
  <meta name="description" content="Resultat från Linas formulärdemo. Uppgifterna visas som text utan att mejl skickas eller information lagras.">
  <link rel="stylesheet" href="css/style.css">
  <script src="js/script.js" defer></script>
</head>
<body>
<a href="#innehall">Hoppa till huvudinnehållet</a>
<header class="site-header">
  <div><a href="index.html">Lina Ek</a>
  <nav class="main-nav" aria-label="Huvudmeny"><ul class="main-nav__list"><li><a class="main-nav__link" href="index.html">Hem</a></li>
<li><a class="main-nav__link" href="kompetenser.html">Kompetenser</a></li>
<li><a class="main-nav__link" href="projekt.html">Projekt</a></li>
<li><a class="main-nav__link" href="utbildning.html">Utbildning</a></li>
<li><a class="main-nav__link" href="referenser.html">Referenser</a></li>
<li><a class="main-nav__link" href="kontakt.html">Kontakt</a></li></ul></nav></div>
</header>
<main id="innehall">
<h1>Svar från formulärdemonstrationen</h1>
<?php if (!$posted): ?>
<p>Du har inte skickat något formulär ännu.</p>
<?php elseif ($errors): ?>
<section aria-labelledby="error-title"><h2 id="error-title">Kontrollera uppgifterna</h2><ul>
<?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?>
</ul></section>
<?php else: ?>
<p>Formuläret har tagits emot för visning. Inget mejl har skickats och uppgifterna sparas inte i en databas.</p>
<dl><dt>Namn</dt><dd><?= e($name) ?></dd><dt>E-post</dt><dd><?= e($email) ?></dd><dt>Ämne</dt><dd><?= e($topics[$topic]) ?></dd><dt>Avsändare</dt><dd><?= e($senders[$sender]) ?></dd><dt>Meddelande</dt><dd><?= e($message) ?></dd></dl>
<?php endif; ?>
<p><a href="kontakt.html">Tillbaka till kontaktformuläret</a></p>
</main>
<footer><div><p>Lina Ek · Fiktiv portfolio · 2026</p><p>Personen, meriterna och projekten är påhittade för ett utbildningsprojekt.</p><a href="kontakt.html">Till kontaktinformationen</a></div></footer>
</body>
</html>
