<?php if (empty($wypozyczenia)): ?>
  <p>Nie masz aktualnie wypożyczonych książek.</p>
<?php endif; ?>

<div class="books-grid">
<?php foreach ($wypozyczenia as $ksiazka): ?>
  <?php if ($ksiazka['czy_zwrocona'] === 'nie'): ?>

  <?php
    $dzis = new DateTime();
    $zwrot = new DateTime($ksiazka['data_zwrotu']);
    $dni = $dzis->diff($zwrot)->days;
    if ($ksiazka['czy_zwrocona'] === 'tak') {
        $badgeClass = 'success';
        $badgeText  = 'Zwrócona';
    } else {
        if ($dzis > $zwrot) {
            $badgeClass = 'danger';
            $badgeText  = 'Po terminie';
        } else {
            $badgeClass = 'warning';
            $badgeText  = "Do zwrotu za $dni dni";
        }
    }
  ?>

  <div class="book-card">
    <div class="book-content">
      <h3 class="book-title"><?= htmlspecialchars($ksiazka['tytul']) ?></h3>
      <p class="book-author"><?= htmlspecialchars($ksiazka['autor']) ?></p>

    <span class="badge <?= $badgeClass ?>">
    <?= $badgeText ?>
    </span>


      <div class="book-info">
        <div>
          <span>📅 Wypożyczono</span>
          <strong><?= $ksiazka['data_wypoz'] ?></strong>
        </div>
        <div>
          <span>⏳ Termin zwrotu</span>
          <strong class="due-date"><?= $ksiazka['data_zwrotu'] ?></strong>
        </div>
      </div>

      <form method="POST" action="przedluz.php">
        <input type="hidden" name="tytul" value="<?= htmlspecialchars($ksiazka['tytul']) ?>">
        <button class="btn primary">🔁 Przedłuż wypożyczenie</button>
      </form>
    </div>
  </div>

  <?php endif; ?>
<?php endforeach; ?>
</div>
