
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Visitor Counter</title>
  <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f4;
        text-align: center;
        padding: 50px;
    }
    h1 {
        color: #333;
    }
    .counter {
        font-size: 2em;
        color: #FF5733;
        margin-top: 20px;
    }
  </style>
</head>
<body>
  <h1>Welcome to Our Website</h1>
  <p class="counter">You are visitor number:</p>

  <?php
    // Initialize the visitor count file
    $counterFile = "counter.txt";

    // Check if the file exists
    if (!file_exists($counterFile)) {
        // If it doesn't exist, create the file and set the initial count to 0
        file_put_contents($counterFile, 0);
    }

    // Read the current count from the file
    $visitorCount = file_get_contents($counterFile);

    // Increment the count
    $visitorCount++;

    // Write the new count back to the file
    file_put_contents($counterFile, $visitorCount);

    // Display the visitor count
    echo "<div class='counter'>$visitorCount</div>";
  ?>
</body>
</html>
