<?php

/**
 * Generator that goes through an executed PDO statement and yields each set
 * of rows where $keyField has the same value.
 *
 * @param PDOStatement $stmt The PDOStatement to fetch rows from. Must be ordered by the key field.
 * @param string $keyField The field name to group rows by. Defaults to 'id'.
 *
 * @return Generator yields arrays of rows grouped by the key field.
 */
function aggregatePDOResult($stmt, $keyField = 'id')
{
    $keyValue = null;

    $rows = null;

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        if ($rows == null || $row[$keyField] != $keyValue) {
            $keyValue = $row[$keyField];
            if ($rows != null) {
                yield $rows;
            }

            $rows = [];
        }

        $rows[] = $row;
    }

    // yield for last set of rows
    if ($rows != null) {
        yield $rows;
    }
}

?>
