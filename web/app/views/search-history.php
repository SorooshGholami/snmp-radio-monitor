<?php
/**
 * Device history search results, shown as a panel over the dashboard.
 *
 * Handles both searches the navbar offers: by address, identity or date, and
 * by hour of day. These were two files, searchbox.php and Timesearchbox.php,
 * containing the same table markup and the same slide-out panel twice over.
 *
 * Both previously called PDO::prepare() and then concatenated the search term
 * into the SQL string before preparing it, so the prepared statement carried
 * no parameters and provided no protection at all.
 *
 * Included by dashboard.php. Not a standalone page.
 */

declare(strict_types=1);

/** @var list<array<string, mixed>> $historyRows */
$historyRows  = [];
$historyLabel = '';
$searched     = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && (isset($_POST['history_search']) || isset($_POST['hour_search']))) {
    csrf_verify();
    $searched = true;

    if (isset($_POST['history_search'])) {
        $term = trim((string) $_POST['history_search']);
        $historyLabel = $term;

        $historyRows = db_all(
            'SELECT IP, Identity, SignalStrength, PortSpeed, LastUpdate
               FROM Information
              WHERE IP = ? OR Identity = ? OR DATE(LastUpdate) = ?
              ORDER BY LastUpdate DESC
              LIMIT 500',
            [$term, $term, $term]
        );
    } else {
        $hour = (string) $_POST['hour_search'];

        if (ctype_digit($hour) && (int) $hour >= 0 && (int) $hour <= 23) {
            $historyLabel = sprintf('%02d:00', (int) $hour);

            $historyRows = db_all(
                'SELECT IP, Identity, SignalStrength, PortSpeed, LastUpdate
                   FROM Information
                  WHERE HOUR(LastUpdate) = ?
                  ORDER BY LastUpdate DESC
                  LIMIT 500',
                [(int) $hour]
            );
        }
    }
}

if (!$searched) {
    return;
}
?>
<div id="historyPanel" class="sidenav open">
  <a href="javascript:void(0)" class="closebtn"
     onclick="document.getElementById('historyPanel').classList.remove('open')">&times;</a>

  <h3 class="panel-title">History for <?= e($historyLabel) ?></h3>

<?php if ($historyRows === []): ?>
  <p class="panel-empty">No history recorded for that search.</p>
<?php else: ?>
  <table class="table history-table">
    <thead>
      <tr>
        <th>IP</th>
        <th>Identity</th>
        <th>Signal strength</th>
        <th>Port speed</th>
        <th>Recorded</th>
      </tr>
    </thead>
    <tbody>
<?php foreach ($historyRows as $row): ?>
      <tr>
        <td><?= e((string) $row['IP']) ?></td>
        <td><?= e((string) $row['Identity']) ?></td>
        <td><?= e((string) $row['SignalStrength']) ?></td>
        <td><?= e((string) $row['PortSpeed']) ?></td>
        <td><?= e((string) $row['LastUpdate']) ?></td>
      </tr>
<?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>
</div>
