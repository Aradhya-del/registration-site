<?php
// submit.php
// Simple server-side handling for registration form.
// Saves nothing to disk — just validates and displays submitted values.

function clean($s) {
    return htmlspecialchars(trim($s), ENT_QUOTES, 'UTF-8');
}

$errors = [];

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Redirect back to form if accessed directly
    header("Location: index.html");
    exit;
}

// Collect and clean inputs
$name          = isset($_POST['name']) ? clean($_POST['name']) : '';
$email         = isset($_POST['email']) ? clean($_POST['email']) : '';
$phone         = isset($_POST['phone']) ? clean($_POST['phone']) : '';
$dob           = isset($_POST['dob']) ? clean($_POST['dob']) : '';
$gender        = isset($_POST['gender']) ? clean($_POST['gender']) : '';
$qualification = isset($_POST['qualification']) ? clean($_POST['qualification']) : '';
$skills        = isset($_POST['skills']) ? clean($_POST['skills']) : '';
$address       = isset($_POST['address']) ? clean($_POST['address']) : '';
$consent       = isset($_POST['consent']) ? true : false;

// Server-side validation (must match client-side expectations)
if ($name === '')  $errors[] = "Name is required.";
if ($email === '') $errors[] = "Email is required.";
if ($phone === '') $errors[] = "Phone is required.";
if (!$consent)      $errors[] = "You must confirm that the information is correct.";

// basic email format check
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}

// phone basic check (digits, +, -, spaces)
if ($phone !== '' && !preg_match('/^[0-9+\-\s]{6,20}$/', $phone)) {
    $errors[] = "Please enter a valid phone number (6-20 characters, digits, +, - and spaces allowed).";
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Registration Result</title>
  <link rel="stylesheet" href="css/style.css" />
  <style>
    /* small additional styling for result page */
    .result { max-width: 820px; margin: 20px auto; background: #fff; padding: 14px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
    .error { color: #b22222; font-weight: 700; }
    .success { color: #0b661a; font-weight: 700; }
    dl { display: grid; grid-template-columns: 180px 1fr; gap: 8px 12px; }
    dt { font-weight: 700; color: #0b3b66; }
    dd { margin: 0; }
    .actions { margin-top: 12px; }
    .actions a, .actions button { text-decoration: none; padding: 8px 12px; border-radius: 6px; border: none; cursor: pointer; }
    .actions a { background: #0b61a4; color: #fff; margin-right: 8px; }
    .actions button { background: #f0f3f6; color: #222; }
  </style>
</head>
<body>
  <header style="padding:20px 20px 0;">
    <h1>Registration Result</h1>
  </header>

  <main>
    <div class="result">
<?php if (!empty($errors)): ?>
      <div class="error">
        <p><strong>There were problems with your submission:</strong></p>
        <ul>
          <?php foreach ($errors as $err): ?>
            <li><?php echo $err; ?></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="actions">
        <a href="index.html">Go back to form</a>
      </div>

<?php else: ?>
      <div class="success">
        <p><strong>Form submitted successfully — here is the formatted information:</strong></p>
      </div>

      <dl>
        <dt>Full Name</dt><dd><?php echo $name; ?></dd>

        <dt>Email</dt><dd><?php echo $email; ?></dd>

        <dt>Phone</dt><dd><?php echo $phone; ?></dd>

        <dt>Date of Birth</dt><dd><?php echo $dob ?: '—'; ?></dd>

        <dt>Gender</dt><dd><?php echo $gender ?: '—'; ?></dd>

        <dt>Qualification</dt><dd><?php echo $qualification ?: '—'; ?></dd>

        <dt>Skills</dt><dd><?php echo $skills ? nl2br($skills) : '—'; ?></dd>

        <dt>Address</dt><dd><?php echo $address ? nl2br($address) : '—'; ?></dd>

        <dt>Confirmed</dt><dd><?php echo $consent ? 'Yes' : 'No'; ?></dd>
      </dl>

      <div class="actions">
        <a href="index.html">Submit another response</a>
        <button onclick="window.print()">Print / Save as PDF</button>
      </div>
<?php endif; ?>
    </div>
  </main>

  <footer style="padding:20px;">
    <p>&copy; <span id="year"></span> Registration App</p>
  </footer>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    $("#year").text(new Date().getFullYear());
  </script>
</body>
</html>
