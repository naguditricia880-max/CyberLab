
<?php
$user = $_POST['username'] ?? '';
$pass = $_POST['password'] ?? '';

echo "Username: " . htmlspecialchars($user, ENT_QUOTES, 'UTF-8') . "<br>\n";
echo "Password: " . htmlspecialchars($pass, ENT_QUOTES, 'UTF-8') . "<br>\n";
echo "YOU HAVE BEEN HACKED. Try elsewhere.";
?>