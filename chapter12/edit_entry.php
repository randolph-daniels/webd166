<?php
// WEBD166 Chapter 12 - STUDENT STARTER: edit_entry.php
// Goal: retrieve ONE blog entry, show a sticky edit form, and UPDATE it.
// Search for TODO 1-5. Reuse patterns from add_entry.php and delete_entry.php.

declare(strict_types=1);
require_once __DIR__ . '/db.php';

$message = '';
$id = valid_id(
($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST'
? ($_POST['id'] ?? null)
: ($_GET['id'] ?? null)
);
$title = '';
$entry = '';
$showForm = false;
$token = csrf_token();

if ($id === null) {
http_response_code(400);
$message = 'A valid blog entry ID is required.';
} elseif (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
// Reuse the POST, CSRF, and form-validation patterns from add_entry.php.
$title = trim((string) ($_POST['title'] ?? ''));
$entry = trim((string) ($_POST['entry'] ?? ''));
$showForm = true; // Keep submitted values visible if validation fails.

if (!csrf_valid($_POST['csrf_token'] ?? null)) {
http_response_code(400);
$message = 'The form expired. Refresh and try again.';
} elseif ($title === '' || $entry === '' || title_too_long($title)) {
$message = 'Enter a title (up to 100 characters) and an entry.';
} else {
try {
$dbc = db_connect();

// TODO 1: Write a prepared UPDATE statement.
// Update title and entry in entries WHERE id = ? (three placeholders).
$stmt = $dbc->prepare('UPDATE entries SET title = ?, entry = ? WHERE id = ?');

// TODO 2: Bind the two string values and one integer ID.
$stmt->bind_param('ssi', $title, $entry, $id);

// TODO 3: Execute the statement; close it and the connection.
// On success (even if the text did not change), redirect with HTTP 303:
// Location: view_entries.php?updated=1
// Remember exit after header().
$stmt->execute();
$stmt->close();
$dbc->close();
header('Location: view_entries.php?updated=1', true, 303);
exit;
} catch (mysqli_sql_exception $error) {
log_database_error($error);
http_response_code(500);
$message = 'Unable to update the blog entry.';
}
}
} else {
// GET: retrieve the original values for the editing form.
try {
$dbc = db_connect();

// TODO 4: Reuse the prepared SELECT-by-ID pattern from delete_entry.php.
// SELECT title, entry FROM entries WHERE id = ?
// Bind the integer ID, execute, and use get_result()->fetch_assoc().
// Save the returned associative array in $row and close the statement.
$stmt = $dbc->prepare('SELECT title, entry FROM entries WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

$dbc->close();
if ($row === null) {
$message = 'No blog entry was found for that ID.';
} else {
$title = (string) $row['title'];
$entry = (string) $row['entry'];
$showForm = true;
}
} catch (mysqli_sql_exception $error) {
log_database_error($error);
http_response_code(500);
$message = 'Unable to retrieve the blog entry.';
}
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Edit a Blog Entry</title>
<link rel="stylesheet" href="blog.css">
</head>
<body>
<main>
<h1>Edit a Blog Entry</h1>
<p><a href="view_entries.php">Back to entries</a></p>

<?php if ($message !== ''): ?>
<p class="error" role="alert"><?= e($message) ?></p>
<?php endif; ?>

<?php if ($showForm && $id !== null): ?>
<form method="post">
<input type="hidden" name="id" value="<?= (int) $id ?>">
<input type="hidden" name="csrf_token" value="<?= e($token) ?>">

<label for="title">Entry title</label>
<input id="title" type="text" name="title" maxlength="100"
value="<?= e($title) ?>" required>

<label for="entry">Entry text</label>
<textarea id="entry" name="entry" rows="6" required><?= e($entry) ?></textarea>

<!-- TODO 5: The e() helper escapes HTML special characters via htmlspecialchars() so user input is safe to output without XSS. The inputs remain visible on errors because $title and $entry are repopulated from $_POST and $showForm is set to true on POST requests. -->
<div class="actions">
<button type="submit">Update this entry</button>
<a href="view_entries.php">Cancel</a>
</div>
</form>
<?php endif; ?>
</main>
</body>
</html>