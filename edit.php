<?php
declare(strict_types=1);

require_once 'config.php';

function validateRegistration(array $input, array &$errors): array {
    $registration_number = trim((string)($input['registration_number'] ?? ''));
    $participant_name = trim((string)($input['participant_name'] ?? ''));
    $activity_name = trim((string)($input['activity_name'] ?? ''));
    $event_period = trim((string)($input['event_period'] ?? ''));
    $status = trim((string)($input['status'] ?? ''));

    if ($registration_number === '') $errors[] = 'Registration number is required.';
    if ($participant_name === '') $errors[] = 'Participant name is required.';
    if ($activity_name === '') $errors[] = 'Activity name is required.';
    if ($event_period === '') $errors[] = 'Event period is required.';
    if (!in_array($status, ['Registered', 'Withdrawn'], true)) {
        $errors[] = 'Status must be Registered or Withdrawn.';
    }

    return [
        'registration_number' => $registration_number,
        'participant_name' => $participant_name,
        'activity_name' => $activity_name,
        'event_period' => $event_period,
        'status' => $status,
    ];
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM registrations WHERE id = :id');
$stmt->execute([':id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    header('Location: index.php');
    exit;
}

$errors = [];
$values = $record;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values = validateRegistration($_POST, $errors);
    if (!$errors) {
        $update = $pdo->prepare('UPDATE registrations SET registration_number = :registration_number, participant_name = :participant_name, activity_name = :activity_name, event_period = :event_period, status = :status WHERE id = :id');
        $update->execute([
            ':registration_number' => $values['registration_number'],
            ':participant_name' => $values['participant_name'],
            ':activity_name' => $values['activity_name'],
            ':event_period' => $values['event_period'],
            ':status' => $values['status'],
            ':id' => $id
        ]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Record | Activity Registration Information System</title>
    <style>        :root {
            --bg: #090A0C;
            --surface: #121418;
            --elevated: #1B1E24;
            --ink: #F1F3F5;
            --muted: #98A0AB;
            --border: rgba(241, 243, 245, 0.12);
            --borderStrong: rgba(241, 243, 245, 0.28);
        }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--bg); color: var(--ink); font-family: 'Segoe UI', system-ui, sans-serif; line-height: 1.6; }
        .topBar { background: var(--surface); border-bottom: 1px solid var(--border); padding: 1.05rem 1.5rem; }
        .topBarInner { max-width: 980px; margin: 0 auto; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 0.75rem; }
        .topBar h1 { margin: 0; font-size: 1.25rem; letter-spacing: -0.02em; }
        .topBar a { color: var(--ink); text-decoration: none; border: 1px solid var(--border); background: var(--elevated); padding: 0.4rem 0.85rem; border-radius: 6px; font-size: 0.85rem; }
        .topBar a:hover { border-color: var(--borderStrong); }
        .wrap { max-width: 980px; margin: 1.75rem auto; padding: 0 1.25rem 3rem; }
        .panel { background: var(--surface); border: 1px solid var(--border); border-radius: 10px; padding: 1.5rem; }
        .actionsBar { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 0.75rem; margin-bottom: 1.1rem; }
        .btn { display: inline-block; padding: 0.55rem 1rem; border-radius: 6px; background: var(--ink); color: var(--bg); text-decoration: none; border: 1px solid var(--ink); font: inherit; font-size: 0.88rem; font-weight: 600; cursor: pointer; }
        .btn:hover { background: #DCE0E6; }
        .btnGhost { background: var(--elevated); color: var(--ink); border-color: var(--border); }
        .btnGhost:hover { border-color: var(--borderStrong); }
        .btnDanger { background: #2D1A1D; color: #F8D7DA; border-color: #6E3239; }
        .btnDanger:hover { background: #3E2126; }
        table { width: 100%; border-collapse: collapse; border: 1px solid var(--border); border-radius: 8px; overflow: hidden; }
        th, td { text-align: left; padding: 0.68rem 0.8rem; border-bottom: 1px solid var(--border); font-size: 0.9rem; }
        th { background: var(--elevated); color: var(--muted); font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.04em; }
        .rowLinks a { margin-right: 0.75rem; color: var(--ink); font-weight: 500; text-decoration: underline; text-underline-offset: 3px; }
        .field { margin-bottom: 1rem; }
        .field label { display: block; font-weight: 600; margin-bottom: 0.32rem; font-size: 0.9rem; }
        .field input, .field select { width: 100%; padding: 0.6rem 0.78rem; border: 1px solid var(--borderStrong); border-radius: 6px; background: var(--bg); color: var(--ink); font: inherit; }
        .errors { background: #241618; border: 1px solid #6E3239; color: #F8D7DA; padding: 0.9rem 1.05rem; border-radius: 8px; margin-bottom: 1.1rem; }
        .errors ul { margin: 0.35rem 0 0; padding-left: 1.2rem; }
        .detailList { margin: 0 0 1.4rem; padding: 0; list-style: none; }
        .detailList li { display: flex; justify-content: space-between; gap: 1rem; padding: 0.65rem 0; border-bottom: 1px solid var(--border); }
        .detailList li span { color: var(--muted); }
</style>
</head>
<body>
    <header class="topBar">
        <div class="topBarInner">
            <h1>Activity Registration Information System</h1>
            <a href="index.php">Back to List</a>
        </div>
    </header>
    <main class="wrap">
        <section class="panel">
            <h2>Edit Record #<?php echo (int)$id; ?></h2>
            <?php if ($errors): ?>
                <div class="errors" role="alert">
                    <strong>Please fix the following:</strong>
                    <ul><?php foreach ($errors as $e): ?><li><?php echo htmlspecialchars($e, ENT_QUOTES, 'UTF-8'); ?></li><?php endforeach; ?></ul>
                </div>
            <?php endif; ?>
            <form method="post" action="edit.php?id=<?php echo (int)$id; ?>">
                <div class="field">
                    <label for="registration_number">Registration Number</label>
                    <input id="registration_number" name="registration_number" type="text" value="<?php echo htmlspecialchars((string)($values['registration_number'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <div class="field">
                    <label for="participant_name">Participant Name</label>
                    <input id="participant_name" name="participant_name" type="text" value="<?php echo htmlspecialchars((string)($values['participant_name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <div class="field">
                    <label for="activity_name">Activity Name</label>
                    <input id="activity_name" name="activity_name" type="text" value="<?php echo htmlspecialchars((string)($values['activity_name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <div class="field">
                    <label for="event_period">Event Period</label>
                    <input id="event_period" name="event_period" type="text" value="<?php echo htmlspecialchars((string)($values['event_period'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <div class="field">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <option value="Registered" <?php echo ((string)($values['status'] ?? '') === 'Registered') ? 'selected' : ''; ?>>Registered</option>
                        <option value="Withdrawn" <?php echo ((string)($values['status'] ?? '') === 'Withdrawn') ? 'selected' : ''; ?>>Withdrawn</option>
                    </select>
                </div>
                <button class="btn" type="submit">Update Record</button>
                <a class="btn btnGhost" href="index.php">Cancel</a>
            </form>
        </section>
    </main>
</body>
</html>
