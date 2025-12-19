<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Submit Your Details</title>
</head>
<body>
    <h1>Submit Your Details</h1>
    <form action="process.php" method="post" enctype="multipart/form-data">
        <label for="name">Name:</label><br>
        <input type="text" id="name" name="name" required><br><br>

        <label for="phone">Phone Number:</label><br>
        <input type="tel" id="phone" name="phone" required><br><br>

        <label for="address">Address:</label><br>
        <textarea id="address" name="address" required></textarea><br><br>

        <label for="cv">Upload CV:</label><br>
        <input type="file" id="cv" name="cv" accept=".pdf,.doc,.docx" required><br><br>

        <input type="submit" value="Submit">
    </form>
</body>
</html>
