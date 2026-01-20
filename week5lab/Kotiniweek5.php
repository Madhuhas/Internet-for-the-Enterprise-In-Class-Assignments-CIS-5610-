<!DOCTYPE html>
<!--Sai Madhuhas Kotini-->
<!--Week5Lab-->
<html>
    <head>
<meta charset="utf-8">
    <title>String Manipulation Assignment</title>
</head>
<body>
    <h1>String Manipulation Assignment</h1>
    <form action="Kotiniweek5.php" method="post">
        <label for="string1">String 1:</label>
        <input type="text" id="string1" name="string1" required><br>

        <label for="string2">String 2:</label>
        <input type="text" id="string2" name="string2" required><br>

        <label for="caseModification">Choose Case Modification:</label>
        <select id="caseModification" name="caseModification">
            <option value="original">Original Case</option>
            <option value="uppercase">Uppercase</option>
            <option value="lowercase">Lowercase</option>
        </select><br>

        <input type="submit" value="Submit">
    </form>
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Retrieve input strings from the form
        $string1 = $_POST['string1'];
        $string2 = $_POST['string2'];

        // Retrieve case modification option
        $caseModification = $_POST['caseModification'];

        // Calculate character and word count
        $charCount1 = strlen($string1);
        $charCount2 = strlen($string2);
        $wordCount1 = str_word_count($string1);
        $wordCount2 = str_word_count($string2);

        // Compare strings
        $comparisonResult = strcmp($string1, $string2);

        // Modify case based on user selection
        if ($caseModification === 'uppercase') {
            $modifiedString1 = strtoupper($string1);
            $modifiedString2 = strtoupper($string2);
        } elseif ($caseModification === 'lowercase') {
            $modifiedString1 = strtolower($string1);
            $modifiedString2 = strtolower($string2);
        } else {
            // Original case
            $modifiedString1 = $string1;
            $modifiedString2 = $string2;
        }

        // Find common and uncommon words
        $commonWords = array_intersect(str_word_count($string1, 1), str_word_count($string2, 1));
        $uncommonWords = array_diff(str_word_count($string1, 1), str_word_count($string2, 1));

        // Extract substrings
        $subString1 = substr($string1, 0, 5); // Example: first 5 characters
        $subString2 = substr($string2, -3); // Example: last 3 characters

        // Display results
        echo "<p>String 1: $string1</p>";
        echo "<p>String 2: $string2</p>";
        echo "<p>Character Count (String 1): $charCount1</p>";
        echo "<p>Character Count (String 2): $charCount2</p>";
        echo "<p>Word Count (String 1): $wordCount1</p>";
        echo "<p>Word Count (String 2): $wordCount2</p>";
        echo "<p>String Comparison Result: $comparisonResult</p>";
        echo "<p>Modified String 1: $modifiedString1</p>";
        echo "<p>Modified String 2: $modifiedString2</p>";
        echo "<p>Common Words: " . implode(', ', $commonWords) . "</p>";
        echo "<p>Uncommon Words: " . implode(', ', $uncommonWords) . "</p>";
        echo "<p>Substring (String 1): $subString1</p>";
        echo "<p>Substring (String 2): $subString2</p>";
    }
    ?>
</body>
</html>
