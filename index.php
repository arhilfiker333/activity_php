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
                //the 3 variables
                echo "String: a value to represent text in PHP, it is used to store and alter information.<br/>";
                echo "Integer: a whole number that can be both positive and negative.<br/>";
                echo "Boolean: a a truth value that can be either true or false meaning positive and negative.<br/>";
                //echo for comparing java and php.
                echo "The difference between php and java is that php is server side and more for background things like authentication, while java is client-side and or frontend like dynamic.<br/>";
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
        
        <?php
        //function that has at least 2 variables being string and integer.
            class Student{
                private $name;
                private $gpa;

                function set_name($name) {
                    $this->name = $name;
                }
                function get_name() {
                    return $this->name;
                }
                function set_gpa($gpa) {
                    $this->gpa = gpa;
                }
                function get_gpa() {
                    return $this->gpa;
                }
                function __construct($name, $gpa) {
                    $this->name = $name;
                    $this->gpa = $gpa;
                }
                function printME() {
                    echo $this->name." has a GPA of ".$this->gpa;
                }
            }
            //displaying results.
            $aStudent = new Student("Aiden Hilfiker",4.0);
            $aStudent->printMe();
        ?>

    </p>
    </main>
</body>
</html>