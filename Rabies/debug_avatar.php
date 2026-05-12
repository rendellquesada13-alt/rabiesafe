<?php
// TEMPORARY DEBUG FILE - delete after fixing
// Visit: debug-profile.php?username=YOUR_USERNAME
include_once 'connect.php';

$username = isset($_GET['username']) ? mysqli_real_escape_string($conn, $_GET['username']) : '';
if (empty($username)) die("Add ?username=YOUR_USERNAME to the URL");

echo "<h2>DB Debug for: $username</h2><pre>";

// 1. Check user exists
$r = mysqli_query($conn, "SELECT username, profile_name, email, bio FROM users WHERE username='$username' LIMIT 1");
echo "1. User row exists: " . ($r && mysqli_num_rows($r) > 0 ? "YES" : "NO") . "\n";
$row = mysqli_fetch_assoc($r);
echo "   profile_name = " . ($row['profile_name'] ?? 'NULL') . "\n";
echo "   email = " . ($row['email'] ?? 'NULL') . "\n\n";

// 2. Check profile_picture column exists and its type
$cols = mysqli_query($conn, "SHOW COLUMNS FROM users");
echo "2. Users table columns:\n";
while ($c = mysqli_fetch_assoc($cols)) {
    $highlight = in_array($c['Field'], ['profile_picture','photo','avatar','picture']) ? " <<<<" : "";
    echo "   {$c['Field']} ({$c['Type']}){$highlight}\n";
}
echo "\n";

// 3. Check current profile_picture value
$r2 = mysqli_query($conn, "SELECT profile_picture FROM users WHERE username='$username' LIMIT 1");
$pr = mysqli_fetch_row($r2);
$pic = $pr[0] ?? null;
echo "3. profile_picture:\n";
if ($pic === null) echo "   NULL\n";
elseif ($pic === '') echo "   EMPTY STRING\n";
else echo "   " . strlen($pic) . " bytes, first 20 bytes hex: " . bin2hex(substr($pic,0,20)) . "\n";
echo "\n";

// 4. Test a simple UPDATE (text only, no image)
$test = mysqli_query($conn, "UPDATE users SET bio='debug_test_".time()."' WHERE username='$username'");
echo "4. Test UPDATE (text): " . ($test ? "OK" : "FAILED: " . mysqli_error($conn)) . "\n\n";

// 5. Check PHP upload settings
echo "5. PHP upload settings:\n";
echo "   upload_max_filesize = " . ini_get('upload_max_filesize') . "\n";
echo "   post_max_size = " . ini_get('post_max_size') . "\n";
echo "   max_allowed_packet (MySQL): ";
$mp = mysqli_fetch_assoc(mysqli_query($conn, "SHOW VARIABLES LIKE 'max_allowed_packet'"));
echo ($mp ? $mp['Value'] . " bytes (" . round($mp['Value']/1024/1024,1) . "MB)" : "unknown") . "\n\n";

// Revert the test bio change
$r3 = mysqli_query($conn, "SELECT bio FROM users WHERE username='$username' LIMIT 1");
echo "Done. Check results above.";
echo "</pre>";