<!-- Aiden Hilfiker - 11/09/25 -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exploring WordPress Customization</title>
</head>
<body>
    <header>
        <h1>Exploring WordPress Customization</h1>
    </header>
    <main>
       <p>
        Aiden Hilfiker
       </p>
       <p>
        11/09/25
       </p>
    <p>
        <?php
            function showValue() {
                echo "String: a value to represent text in PHP, it is used to store and alter information.<br/>";
                echo "Integer: a whole number that can be both positive and negative.<br/>";
                echo "Boolean: a a truth value that can be either true or false meaning positive and negative.<br/>";
                return;
            }

            function showInputValue($inVal){
                echo "input value: " . $inVal . "<br/>";
                return;
            }

            function returnVariableAddition($inVal1, $inVal2)
            {
                return ($inVal1 + $inVal2);
            }

            function runFunctions()
            {
                showValue();
                showInputValue("I like cheese");
                echo returnVariableAddition(2,2);
            }

            runFunctions();
        ?>
    </p>
    </main>
</body>
</html>