<?php
/**
 * The bell menu in the top navigation: a live count of unacknowledged alerts
 * and a table of the open ones, with bulk delete.
 *
 * Included by layout_header(). Not a standalone page.
 *
 * The count used to be re-fetched every second. Ten seconds is enough for a
 * poller that samples devices every two, and it means six requests a minute
 * per open tab instead of sixty.
 */

declare(strict_types=1);

$openAlerts = db_all(
    'SELECT id, IP, Identity, CurrentPortSpeed, TruePortSpeed,
            CurrentSignalStrength, TrueSignalStrength, LastUpdate
       FROM Alert
      WHERE BellTable = 1
      ORDER BY id DESC
      LIMIT 100'
);
?>
              <li class="dropdown nav-item" id="alertMenu">
                <a href="javascript:void(0)" class="dropdown-toggle nav-link" data-toggle="dropdown">
                  <i class="tim-icons icon-bell-55"></i>
                  <span class="badge badge-danger" id="alertCount">0</span>
                  <p class="d-lg-none">Notifications</p>
                </a>

                <div class="dropdown-menu dropdown-menu-right dropdown-navbar alert-panel">
                  <form method="post" action="<?= e(base_path('api/alerts-delete.php')) ?>" id="alertDeleteForm">
                    <?= csrf_field() ?>
                    <table class="table alert-table">
                      <thead>
                        <tr>
                          <th><input type="checkbox" id="alertSelectAll" title="Select all"></th>
                          <th>IP</th>
                          <th>Identity</th>
                          <th>Port speed</th>
                          <th>Expected</th>
                          <th>Signal</th>
                          <th>Expected</th>
                          <th>Last update</th>
                        </tr>
                      </thead>
                      <tbody>
<?php if ($openAlerts === []): ?>
                        <tr><td colspan="8">No open alerts.</td></tr>
<?php else: ?>
<?php   foreach ($openAlerts as $alert): ?>
                        <tr>
                          <td><input type="checkbox" name="alert_ids[]" class="alert-checkbox"
                                     value="<?= e((string) $alert['id']) ?>"></td>
                          <td><?= e((string) $alert['IP']) ?></td>
                          <td><?= e((string) $alert['Identity']) ?></td>
                          <td><?= e((string) $alert['CurrentPortSpeed']) ?></td>
                          <td><?= e((string) $alert['TruePortSpeed']) ?></td>
                          <td><?= e((string) $alert['CurrentSignalStrength']) ?></td>
                          <td><?= e((string) $alert['TrueSignalStrength']) ?></td>
                          <td><?= e((string) $alert['LastUpdate']) ?></td>
                        </tr>
<?php   endforeach; ?>
<?php endif; ?>
                      </tbody>
                    </table>
                    <div class="text-center">
                      <button type="submit" class="btn btn-success btn-sm">Delete selected</button>
                    </div>
                  </form>
                </div>
              </li>
