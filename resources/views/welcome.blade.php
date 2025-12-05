<!DOCTYPE html>
<html lang="en-us">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EVOTek</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/x-icon" href="/image/favicon.ico">
  </head>

  <body>

    <h1>
      <a href="index.html"target="_parent">EVOTek</a>
    </h1>

    <nav>
      <a href="page1.html"target="_parent">Home</a>
      <a href="page1.html"target="_parent">About</a>
      <a href="page2.html"target="_parent">Contact Us</a>
    </nav> 

    <div class="city">
      <h2>London</h2>
     <p>London is the capital city of England. It is the most populous city in the United Kingdom, with a metropolitan area of over 13 million inhabitants.</p>
      <button class="mytestbtn">Green Button</button>
      <a href="page2.html"target="_parent"><button>Click Me</button></a>
    </div>

    <h1>HTML Buttons</h1>
    <p>The button uses an external JavaScript file.</p>
    <button id="myBtn">Click Me</button>
    <script src="script.js"></script>

    <form action="page2.html">
        <label for="fname">First name:</label><br>
        <input type="text" id="fname" name="fname" value=""><br>
        <label for="lname">Last name:</label><br>
        <input type="text" id="lname" name="lname" value=""><br><br>
        <input type="submit" value="Submit">
    </form> 
        <p>If you click the "Submit" button, the form-data will be sent to a page called "/action_page.php".</p>

  </body>
</html>