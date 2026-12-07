<?php

/**
 * Verify modern password hashes and transparently upgrade legacy plaintext
 * values the first time a valid account signs in.
 *
 * The table and column names are restricted to this fixed allowlist. All
 * account identifiers and password values remain prepared-statement values.
 */
function verify_and_upgrade_password($connection, $table, $idColumn, $id, $storedPassword, $submittedPassword)
{
    $accountTables = array(
        'patreg' => array('id' => 'pid', 'mirror' => null),
        'doctb' => array('id' => 'username', 'mirror' => null),
        'admintb' => array('id' => 'username', 'mirror' => null),
    );

    if (!isset($accountTables[$table]) || $accountTables[$table]['id'] !== $idColumn ||
        !is_string($storedPassword) || !is_string($submittedPassword)) {
        return false;
    }

    $hashInfo = password_get_info($storedPassword);
    $isHash = isset($hashInfo['algo']) && $hashInfo['algo'] !== null && $hashInfo['algo'] !== 0;
    $valid = $isHash
        ? password_verify($submittedPassword, $storedPassword)
        : hash_equals($storedPassword, $submittedPassword);

    if (!$valid) {
        return false;
    }

    if (!$isHash) {
        $newHash = password_hash($submittedPassword, PASSWORD_DEFAULT);
        if ($newHash === false) {
            return false;
        }

        if ($accountTables[$table]['mirror'] !== null) {
            $mirror = $accountTables[$table]['mirror'];
            $update = $connection->prepare(
                "UPDATE `{$table}` SET `password` = ?, `{$mirror}` = ? WHERE `{$idColumn}` = ?"
            );
            if ($update) {
                $update->bind_param('sss', $newHash, $newHash, $id);
                $update->execute();
                $update->close();
            }
        } else {
            $update = $connection->prepare(
                "UPDATE `{$table}` SET `password` = ? WHERE `{$idColumn}` = ?"
            );
            if ($update) {
                $update->bind_param('ss', $newHash, $id);
                $update->execute();
                $update->close();
            }
        }
    }

    return true;
}
