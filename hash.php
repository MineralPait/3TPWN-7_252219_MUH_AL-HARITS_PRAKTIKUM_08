<?php

$hash = password_hash("123", PASSWORD_DEFAULT);

echo "<pre>";
echo "UPDATE pengguna
SET sandi = '" . $hash . "'
WHERE username = 'admin';";
echo "</pre>";

?>