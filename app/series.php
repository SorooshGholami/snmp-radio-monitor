<?php
/**
 * Builds the time series the charts are drawn from.
 *
 * Every chart wants the same shape: a list of values and the matching list of
 * timestamps. The dashboard needed four of these and the device search needed
 * twenty-eight, and each one was written out longhand - a query, a while loop,
 * two string concatenations and a trim, into numbered variables that ran from
 * $data1 to $data28. Two functions cover all thirty-two.
 */

declare(strict_types=1);

/**
 * The shape every chart consumes.
 *
 * @param array<int, array<string, mixed>> $rows
 * @return array{values: list<string>, times: list<string>}
 */
function series_from_rows(array $rows, string $valueColumn): array
{
    return [
        'values' => array_map(
            static fn (array $row): string => (string) $row[$valueColumn],
            $rows
        ),
        'times' => array_map(
            static fn (array $row): string => (string) $row['LastUpdate'],
            $rows
        ),
    ];
}

/**
 * Running count of unacknowledged alerts, for the dashboard's bell chart.
 *
 * @param int|null $days Limit to the last N days, or null for everything.
 * @return array{values: list<string>, times: list<string>}
 */
function alert_count_series(?int $days = null): array
{
    $sql = 'SELECT bellnumber, LastUpdate
              FROM Chart
             WHERE bellnumber IS NOT NULL';
    $params = [];

    if ($days !== null) {
        // Bound as a parameter rather than pasted into an INTERVAL clause.
        $sql .= ' AND LastUpdate >= DATE_SUB(CURDATE(), INTERVAL ? DAY)';
        $params[] = $days;
    }

    $sql .= ' ORDER BY LastUpdate';

    return series_from_rows(db_all($sql, $params), 'bellnumber');
}

/**
 * Port speed or signal strength history for one device, looked up by either
 * its address or the name it reports.
 *
 * The original wrote this query fourteen times per metric, once per time
 * window and once per lookup column, with the search term concatenated into
 * the SQL each time. The operator precedence was wrong in the process: the
 * unparenthesised `IP = ? OR Identity = ? AND PortSpeed IS NOT NULL` binds as
 * `IP = ? OR (Identity = ? AND ...)`, so an address search returned rows with
 * no reading in them.
 *
 * @param 'PortSpeed'|'SignalStrength' $metric
 * @param int|null                     $days   Last N days, or null for everything.
 * @return array{values: list<string>, times: list<string>}
 */
function device_metric_series(string $search, string $metric, ?int $days = null): array
{
    if (!in_array($metric, ['PortSpeed', 'SignalStrength'], true)) {
        throw new InvalidArgumentException("Unknown metric: {$metric}");
    }

    // The column name comes from the whitelist above, never from a request.
    $sql = "SELECT {$metric} AS value, LastUpdate
              FROM Information
             WHERE (IP = ? OR Identity = ?)
               AND {$metric} IS NOT NULL";
    $params = [$search, $search];

    if ($days !== null) {
        $sql .= ' AND LastUpdate >= DATE_SUB(CURDATE(), INTERVAL ? DAY)';
        $params[] = $days;
    }

    $sql .= ' ORDER BY LastUpdate';

    return series_from_rows(db_all($sql, $params), 'value');
}
