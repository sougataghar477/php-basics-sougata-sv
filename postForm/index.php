<?php
session_start();

if (!isset($_POST['submitted'])) {
    //reset error messages and inputs
    $_SESSION['errors'] = [
        'nameError' => '',
        'emailError' => '',
        'subjectError' => '',
        'messageError' => ''
    ];

    $_SESSION['inputs'] = [
        'name' => '',
        'email' => '',
        'subject' => '',
        'message' => ''
    ];
}

$name    = isset($_POST['name'])    ? trim($_POST['name'])    : '';
$email   = isset($_POST['email'])   ? trim($_POST['email'])   : '';
$subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

$_SESSION['inputs'] = [
    'name'    => $name,
    'email'   => $email,
    'subject' => $subject,
    'message' => $message
];

if (isset($_POST['submitted'])) {

    if ($name === '') {
        $_SESSION['errors']['nameError'] = 'Name is required';
    } elseif (strlen($name) < 6) {
        $_SESSION['errors']['nameError'] = 'Name must be at least 6 characters';
    } else {
        $_SESSION['errors']['nameError'] = '';
    }

    if ($email === '') {
        $_SESSION['errors']['emailError'] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['errors']['emailError'] = 'Invalid email format';
    } else {
        $_SESSION['errors']['emailError'] = '';
    }

    if ($subject === '') {
        $_SESSION['errors']['subjectError'] = 'Subject is required';
    } elseif (strlen($subject) < 20) {
        $_SESSION['errors']['subjectError'] = 'Subject must be at least 20 characters';
    } else {
        $_SESSION['errors']['subjectError'] = '';
    }

    if ($message === '') {
        $_SESSION['errors']['messageError'] = 'Message is required';
    } elseif (strlen($message) < 30) {
        $_SESSION['errors']['messageError'] = 'Message must be at least 30 characters';
    } else {
        $_SESSION['errors']['messageError'] = '';
    }
}

$isValid =
    isset($_POST['submitted']) &&
    $_SESSION['errors']['nameError'] === '' &&
    $_SESSION['errors']['emailError'] === '' &&
    $_SESSION['errors']['subjectError'] === '' &&
    $_SESSION['errors']['messageError'] === '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>PHP Form</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>

<?php
if (!$isValid) {
?>
  <form method="POST" class="w-80 mx-auto shadow-xl p-4 rounded-xl mt-20">
    <h1 class="text-4xl font-bold my-4">Post Form</h1>
    <div class="mb-3">
      <input
        name="name"
        required
        minlength="6"
        value="<?php echo htmlspecialchars($_SESSION['inputs']['name']) ?>"
        placeholder="Name"
        class="border w-full p-2">
      <p><?php echo $_SESSION['errors']['nameError'] ?></p>
    </div>

    <div class="mb-3">
      <input
        name="email"
        type="email"
        required
        value="<?php echo htmlspecialchars($_SESSION['inputs']['email']) ?>"
        placeholder="Email"
        class="border w-full p-2">
      <p><?php echo $_SESSION['errors']['emailError'] ?></p>
    </div>

    <div class="mb-3">
      <input
        name="subject"
        required
        minlength="20"
        value="<?php echo htmlspecialchars($_SESSION['inputs']['subject']) ?>"
        placeholder="Subject"
        class="border w-full p-2">
      <p><?= $_SESSION['errors']['subjectError'] ?></p>
    </div>

    <div class="mb-3">
      <textarea
        name="message"
        required
        minlength="30"
        class="border w-full p-2"><?php echo htmlspecialchars($_SESSION['inputs']['message']) ?></textarea>
      <p><?php echo $_SESSION['errors']['messageError'] ?></p>
    </div>

    <button type="submit" name="submitted" class="border px-4 py-2">Submit</button>
  </form>
<?php
} else {
?>
  <div class="w-80 mx-auto shadow-xl p-4 rounded-xl mt-20 break-words">
    <h2 class="text-lg font-bold mb-3">Form Submitted</h2>
    <p><strong>Name:</strong> <?php echo htmlspecialchars($name) ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($email) ?></p>
    <p><strong>Subject:</strong> <?php echo htmlspecialchars($subject) ?></p>
    <p><strong>Message:</strong><br><?php echo nl2br(htmlspecialchars($message)) ?></p>
  </div>
<?php
}
?>

</body>
</html>
