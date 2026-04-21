<?php if (empty($rezerwacje)): ?>
  <p>Nie masz aktualnie zarezerwowanych książek.</p>
<?php endif; ?>

<div class="books-grid">
<?php foreach ($rezerwacje as $ksiazka): ?>

    <?php
        $dzis = new DateTime();

        $status = $ksiazka['status'];

        $badgeClass = '';
        $badgeText  = '';
        $infoText   = '';

        if ($status === 'anulowane') {
            $badgeClass = 'secondary';
            $badgeText  = 'Anulowana';
        }
        elseif ($status === 'oczekujace') {
            $odbiorDo = new DateTime($ksiazka['poczatek']);

            if ($dzis > $odbiorDo) {
                $badgeClass = 'danger';
                $badgeText  = 'Nieodebrana w terminie';
            } else {
                $dniOdbior = $dzis->diff($odbiorDo)->days;
                $badgeClass = 'info';
                $badgeText  = 'Oczekuje na odbiór';
                $infoText   = "Odbiór za $dniOdbior dni";
            }
        }
        elseif ($status === 'odebrane') {
            $zwrotDo = new DateTime($ksiazka['koniec']);

            if ($dzis > $zwrotDo) {
                $badgeClass = 'danger';
                $badgeText  = 'Po terminie';
            } else {
                $dniZwrot = $dzis->diff($zwrotDo)->days;
                $badgeClass = 'warning';
                $badgeText  = 'Wypożyczona';
                $infoText   = "Zwrot za $dniZwrot dni";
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

        <?php if (!empty($infoText)): ?>
            <span class="status-info">
                <?= $infoText ?>
            </span>
        <?php endif; ?>

        <div class="book-info">
            <div>
            <span>📅 Początek rezerwacji</span>
            <strong><?= $ksiazka['poczatek'] ?></strong>
            </div>
            <div>
            <span>⏳ Koniec rezerwacji</span>
            <strong class="due-date"><?= $ksiazka['koniec'] ?></strong>
            </div>
        </div>

        <form method="POST" action="przedluz.php">
            <input type="hidden" name="tytul" value="<?= htmlspecialchars($ksiazka['tytul']) ?>">
            <?php if ($ksiazka['status'] === 'oczekujace'): ?>
                <button class="btn primary">🔁 Przedłuż rezerwacje</button>
            <?php endif; ?>
        </form>
        </div>
    </div>

<?php endforeach; ?>
</div>
