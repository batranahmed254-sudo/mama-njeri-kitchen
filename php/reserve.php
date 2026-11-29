<?php
declare(strict_types=1);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../html/index.html#reservation');
    exit;
}

function clean(string $value): string {
    return trim($value);
}

$name = clean($_POST['name'] ?? '');
$email = clean($_POST['email'] ?? '');
$phone = clean($_POST['phone'] ?? '');
$guests = filter_var($_POST['guests'] ?? '', FILTER_VALIDATE_INT);
$date = clean($_POST['date'] ?? '');
$time = clean($_POST['time'] ?? '');
$message = clean($_POST['message'] ?? '');

$errors = [];
if (mb_strlen($name) < 2 || mb_strlen($name) > 100) $errors[] = 'Enter a name between 2 and 100 characters.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) $errors[] = 'Enter a valid email address.';
if (!preg_match('/^[+0-9 ()-]{7,20}$/', $phone)) $errors[] = 'Enter a valid phone number.';
if ($guests === false || $guests < 1 || $guests > 10) $errors[] = 'Guest count must be between 1 and 10.';
$dateObject = DateTime::createFromFormat('Y-m-d', $date);
if (!$dateObject || $dateObject->format('Y-m-d') !== $date || $date < date('Y-m-d')) $errors[] = 'Choose a valid date that is not in the past.';
if (!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $time)) $errors[] = 'Choose a valid reservation time.';
if (mb_strlen($message) > 1000) $errors[] = 'Your message must be 1,000 characters or fewer.';

function showResult(string $heading, array $items, bool $success = false): never {
    $color = $success ? '#263d32' : '#9b3d31';
    echo '<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Reservation | Mama Njeri\'s Kitchen</title>';
    echo '<body style="margin:0;background:#f7f4ed;font:16px Arial,sans-serif;color:#263d32;display:grid;min-height:100vh;place-items:center"><main style="background:white;padding:38px;max-width:560px;width:calc(100% - 60px);box-shadow:0 12px 40px #0001"><h1 style="color:' . $color . '">' . htmlspecialchars($heading, ENT_QUOTES, 'UTF-8') . '</h1><ul>';
    foreach ($items as $item) echo '<li>' . htmlspecialchars($item, ENT_QUOTES, 'UTF-8') . '</li>';
    echo '</ul><p>We appreciate you choosing Mama Njeri\'s Kitchen.</p><a href="../html/index.html" style="color:#8d682d">← Back to website</a></main></body></html>';
    exit;
}

if ($errors) showResult('Please check your details', $errors);

try {
    require __DIR__ . '/db.php';
    $statement = $pdo->prepare(
        'INSERT INTO reservations (customer_name, email, phone, guests, reservation_date, reservation_time, special_requests)
         VALUES (:name, :email, :phone, :guests, :reservation_date, :reservation_time, :special_requests)'
    );
    $statement->execute([
        ':name' => $name,
        ':email' => $email,
        ':phone' => $phone,
        ':guests' => $guests,
        ':reservation_date' => $date,
        ':reservation_time' => $time,
        ':special_requests' => $message !== '' ? $message : null,
    ]);
    showResult('Your reservation request is in!', [
        'Thank you, ' . $name . '.',
        'Requested for ' . $guests . ' guest(s) on ' . $date . ' at ' . $time . '.',
        'We will contact you to confirm your table.'
    ], true);
} catch (Throwable $exception) {
    error_log($exception->getMessage());
    showResult('We could not save your request', ['Please check that MySQL is running and the database has been imported, then try again.']);
}
