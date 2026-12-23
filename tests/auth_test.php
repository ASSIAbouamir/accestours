<?php
/** Login checks on an in-memory database. Run with: php tests/auth_test.php */

putenv('DB_DSN=sqlite::memory:');
require __DIR__ . '/../doa.php';

function check(bool $condition, string $label): void
{
    echo ($condition ? 'ok   ' : 'FAIL ') . $label . PHP_EOL;
    if (!$condition) {
        exit(1);
    }
}

$dao = new DAO();
$pdo = $dao->connexion();
$pdo->exec('CREATE TABLE users (id INTEGER, email TEXT, password TEXT, nom TEXT, prenom TEXT, job TEXT, photo TEXT, paragraphe TEXT)');
$insert = $pdo->prepare("INSERT INTO users VALUES (?, ?, ?, 'Nom', 'Prenom', '', '', '')");
$insert->execute([1, 'old@example.com', 'plain-secret']);
$insert->execute([2, 'new@example.com', password_hash('good-password', PASSWORD_DEFAULT)]);
$stored = fn(int $id) => $pdo->query("SELECT password FROM users WHERE id = $id")->fetchColumn();

check($dao->checkPassword('new@example.com', 'good-password')['id'] == 2, 'right password is accepted');
check($dao->checkPassword('new@example.com', 'wrong') === null, 'wrong password is refused');
check($dao->checkPassword('nobody@example.com', 'x') === null, 'unknown user is refused');
check($dao->checkPassword('new@example.com', $stored(2)) === null, 'the hash itself is not a password');

check($dao->checkPassword('old@example.com', 'wrong') === null, 'wrong plain-text password is refused');
check($stored(1) === 'plain-secret', 'a failed login changes nothing');
$user = $dao->checkPassword('old@example.com', 'plain-secret');
check($user !== null, 'old plain-text password is accepted');
check(password_verify('plain-secret', $stored(1)), 'old password is hashed after login');
check($dao->checkPassword('old@example.com', 'plain-secret') !== null, 'login still works once hashed');
check(!array_key_exists('password', $user), 'password never leaves the data layer');
