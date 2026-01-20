<!-- Sai Madhuhas Kotini -->
<!DOCTYPE html>
<html lang>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Odd/Even Result</title>
    <style>
        body {
            background-color: #000000; /* Black */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            text-align: center;
            padding: 50px;
        }
        
        .result-container {
            background-color: #fff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            margin: 0 auto;
        }
        .odd {
            color: #FF6347; /* Tomato */
            font-weight: bold;
        }
        .even {
            color: #32CD32; /* Lime Green */
            font-weight: bold;
        }
    
        
    </style>
</head>
<body>
    <div class="result-container">
        <?php
            // Retrieve form data
            $name = $_POST['name'];
            $number = $_POST['number'];

            //validate input
            if (empty($name) || !is_numeric($number)){
                header("Location: KotiniForm.php"); // Redirect back to the form page if input is invalid
                exit();
            }

            if (!empty($name) && is_numeric($number)) {
                echo "<h2>Hello, $name!</h2>";

                if (is_float($number)) {
                    echo "<p>The entered number $number is a floating-point number.</p>";
                } else {
                    echo "<p>The entered number $number is an integer.</p>";
                }

                $result = ($number % 2 == 0) ? "even" : "odd";
                echo "<p>The integer part is $result.</p>";
            } else {
                echo "<h2>Invalid input. Please go back and enter valid information.</h2>";
            }
            
        ?>
    </div>
</body>
<form> 
        <p><input type="submit" value="Back to Form"></p> 
        </form>
</html>

