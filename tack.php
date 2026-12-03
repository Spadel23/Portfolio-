<?php
// Läs datan. Nycklarna i $_POST motsvarar formulärfältens name-attribut.
$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$topic = $_POST["topic"] ?? "";
$reply = $_POST["reply"] ?? "";
$message = trim($_POST["message"] ?? "");

$topics = [
    "jobb" => "Jobberbjudande",
    "projekt" => "Samarbete i projekt",
    "annat" => "Något annat",
];

$topicText = $topics[$topic] ?? "";
$ok = $_SERVER["REQUEST_METHOD"] === "POST"
    && $name !== ""
    && $email !== ""
    && $topicText !== ""
    && $message !== "";
?>
<!DOCTYPE html>
<html lang="sv">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tack – Alex Andersson</title>
  <meta name="description" content="Bekräftelse efter att kontaktformuläret skickats.">
  <link rel="stylesheet" href="css/style.css">
  <script src="js/script.js" defer></script>
</head>
<body>
  <a class="skip-link" href="#main">Hoppa till huvudinnehållet</a>

  <header class="site-header">
    <p class="site-header__brand">Alex Andersson</p>

    <nav class="site-nav" aria-label="Huvudmeny">
      <button
        type="button"
        class="site-nav__toggle"
        data-js-action="toggle"
        aria-expanded="false"
        aria-controls="main-menu"
      >
        Meny
      </button>

      <ul class="site-nav__list" id="main-menu" data-js-target="menu">
        <li class="site-nav__item"><a class="site-nav__link" href="index.html">Om mig</a></li>
        <li class="site-nav__item"><a class="site-nav__link" href="kompetenser.html">Kompetenser</a></li>
        <li class="site-nav__item"><a class="site-nav__link" href="projekt.html">Projekt</a></li>
        <li class="site-nav__item"><a class="site-nav__link" href="utbildning.html">Utbildning och erfarenhet</a></li>
        <li class="site-nav__item"><a class="site-nav__link" href="rekommendationer.html">Rekommendationer</a></li>
        <li class="site-nav__item"><a class="site-nav__link" href="kontakt.html">Kontakt</a></li>
      </ul>
    </nav>
  </header>

  <main id="main" class="page">
    <?php if ($ok): ?>
      <h1 class="thanks__title">Tack!</h1>
      <p class="thanks__text">
        Hej <?= htmlspecialchars($name, ENT_QUOTES, "UTF-8"); ?>, tack för ditt meddelande om ämnet
        <?= htmlspecialchars($topicText, ENT_QUOTES, "UTF-8"); ?>.
        Jag svarar via <?= htmlspecialchars($reply, ENT_QUOTES, "UTF-8"); ?> till
        <?= htmlspecialchars($email, ENT_QUOTES, "UTF-8"); ?>.
      </p>
      <p class="thanks__text">
        Du skrev: <?= nl2br(htmlspecialchars($message, ENT_QUOTES, "UTF-8")); ?>
      </p>
    <?php else: ?>
      <h1 class="thanks__title">Något saknas</h1>
      <p class="thanks__text">
        Formuläret var inte komplett.
        <a class="thanks__link" href="kontakt.html">Gå tillbaka till kontaktsidan</a>
        och försök igen.
      </p>
    <?php endif; ?>
  </main>

  <footer class="site-footer">
    <p class="site-footer__text">
      Fiktiv portfolio för Alex Andersson. Skapad i kursen Webbutveckling, 2026.
    </p>
  </footer>
</body>
</html>         
