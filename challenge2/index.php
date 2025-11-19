<!DOCTYPE html>
<html>
<head>
    <title>Challenge 2 - Moo Says</title>
    <link rel="stylesheet" href="../static/style.css">
</head>
<body>

    <div class="container">
        <h1> Moo Says </h1>
        <p class="cow-subtitle">Moo repeats whatever you tell it</p>
        
        <form method="GET" class="cow-form">
            <input type="text" name="msg" placeholder="What should Moo say?" required>
            <button type="submit">Make Moo Say It!</button>
        </form>

                <div class="cow-ascii">
            <pre>
            (__)  
            (oo)  
     /-------\/ 
    / |     ||  
   *  ||----||  
      ~~    ~~  
            </pre>
            <p>Moo the Echo Cow<p>
        </div>

        <?php
        if (isset($_GET['msg'])) {
            $msg = $_GET['msg'];
            echo "<div class='output'>";
            echo "<h3>Moo says:</h3>";
            
            // OPTION 1: Direct command concatenation (MOST VULNERABLE)
            $output = shell_exec("echo Moo says: " . $msg);
            
            // OPTION 2: Using backticks (also vulnerable)
            // $output = `echo Moo says: $msg`;
            
            // OPTION 3: Using system() instead
            // system("echo Moo says: $msg");
            
            echo "<pre class='moo-output'>" . $output . "</pre>";
            
            echo "</div>";
        }
        ?>
        
        <p><a href="../">← Back to challenges</a></p>
    </div>
</body>
</html>