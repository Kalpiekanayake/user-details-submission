<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $name = htmlspecialchars($_POST['name']);
    $phone = htmlspecialchars($_POST['phone']);
    $address = htmlspecialchars($_POST['address']);

    // Handle file upload
    $cv = $_FILES['cv'];
    $uploadDir = 'uploads/';
    $uploadFile = $uploadDir . basename($cv['name']);

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    if (move_uploaded_file($cv['tmp_name'], $uploadFile)) {
        // File uploaded successfully
        $fileContent = file_get_contents($uploadFile);
        $fileDetails = [
            'name' => $cv['name'],
            'type' => $cv['type'],
            'size' => $cv['size']
        ];
    } else {
        die("Error uploading file.");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Details</title>
</head>
<body>
    <h1>User Details</h1>
    <p><strong>Name:</strong> <?php echo $name; ?></p>
    <p><strong>Phone Number:</strong> <?php echo $phone; ?></p>
    <p><strong>Address:</strong> <?php echo nl2br($address); ?></p>

    <h2>CV Details</h2>
    <p><strong>File Name:</strong> <?php echo $fileDetails['name']; ?></p>
    <p><strong>File Type:</strong> <?php echo $fileDetails['type']; ?></p>
    <p><strong>File Size:</strong> <?php echo $fileDetails['size']; ?> bytes</p>

    <h2>CV Content</h2>
    <pre><?php echo htmlspecialchars($fileContent); ?></pre>
</body>
</html>
