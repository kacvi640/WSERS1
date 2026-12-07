<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Best products from Roshen</title>
   <link rel="stylesheet" href="style.css?<?= time()?>">
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
    }
    .container {
      display: flex;
      min-height: 90vh;
    }
    .left {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      border-right: 2px solid #333;
      font-size: 2.5vw;
      font-family: 'Oswald', Arial, sans-serif;
      letter-spacing: 2px;
      padding: 2vw;
      box-sizing: border-box;
      min-width: 300px;
    }
    .right {
      flex: 2.5;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2vw;
    }
    ol {
      width: 100%;
      font-size: 2vw;
      font-weight: bold;
      padding-left: 2vw;
    }
    ol li {
      margin-bottom: 2vw;
      border-bottom: 2px solid #bfc3c7;
      padding-bottom: 1vw;
      font-family: 'Times New Roman', Times, serif;
    }
    .footer-nav {
      margin: 2vw;
      font-size: 1.2vw;
    }
    .footer-nav a {
      color: #111;
      text-decoration: none;
      margin-right: 10px;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="left">
      HERE IS<br>
      PRESENTED<br>
      THE BEST<br>
      PRODUCTS<br>
      FROM ROSHEN<br>
    </div>
    <div class="right">
      <ol>
        <li><a href="buble.php">Roshen Bubble chocolate</li>
        <li><a href="chocolate.php">Roshen Chocolate bar</li>
        <li><a href="milkchocolate.php">Roshen MilkChocolate</li>
        <li><a href="nightKiev.php">Roshen Night Kiev</li>
        <li><a href="coco.php">Roshen KOKO Choco</li>
      </ol>
    </div>
  </div>
  <div class="footer-nav">
    <a href="products.php">Products</a> | <a href="../Roshen.php">Home</a>
  </div>
</body>
</html>