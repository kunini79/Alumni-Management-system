<?php
// --- IMPORTANT ---
// Change 'admin123' to the new password you want to use for your admin account.
$passwordToHash = '123456';

// This generates the secure hash
$hashedPassword = password_hash($passwordToHash, PASSWORD_BCRYPT);

// This displays the hash on the screen
echo "Your new secure password hash is: <br><br>";
echo "<textarea rows='4' cols='80' readonly>" . htmlspecialchars($hashedPassword) . "</textarea>";
echo "<br><br>You can now delete this file.";
?>






