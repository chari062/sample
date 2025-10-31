________________________________________________________________________________
SWAP TWO VARIABLES
<!DOCTYPE html>
<html>
<body>
<form method="post">
A: <input name="a">
B: <input name="b">
<input type="submit" value="Swap">
</form>

<?php
function swap($x, $y){
    $temp = $x;
    $x = $y;
    $y = $temp;
    echo "After swapping: A=$x, B=$y";
}

if($_POST){
    $a = $_POST['a'];
    $b = $_POST['b'];
    swap($a, $b);
}
?>
</body>
</html>
________________________________________________________________________________
ODD OR EVEN
<!DOCTYPE html>
<html>
<body>
<form method="post">
Enter Number: <input name="num">
<input type="submit" value="Check">
</form>

<?php
if($_POST){
    $n = $_POST['num'];
    if($n % 2 == 0)
        echo "$n is Even";
    else
        echo "$n is Odd";
}
?>
</body>
</html>
________________________________________________________________________________
MAX OF 3 NUMBERS
<!DOCTYPE html>
<html>
<body>
<form method="post">
A: <input name="a">
B: <input name="b">
C: <input name="c">
<input type="submit" value="Find Maximum">
</form>

<?php
if($_POST){
    $a=$_POST['a'];
    $b=$_POST['b'];
    $c=$_POST['c'];
    if($a>$b && $a>$c)
        echo "$a is Maximum";
    elseif($b>$c)
        echo "$b is Maximum";
    else
        echo "$c is Maximum";
}
?>
</body>
</html>
________________________________________________________________________________
RANDOM NUMBER
DOCTYPE html>
<html>
<body>
<form method="post">
<input type="submit" value="Generate Random Number">
</form>

<?php
if($_POST){
    echo rand(500, 1000);
}
?>
</body>
</html>
________________________________________________________________________________
PRIME OR NOT
<!DOCTYPE html>
<html>
<body>
<form method="post">
Enter Number: <input name="num">
<input type="submit" value="Check Prime">
</form>

<?php
if($_POST){
    $n = $_POST['num'];
    $count = 0;
    for($i=1; $i<=$n; $i++){
        if($n % $i == 0)
            $count++;
    }
    if($count == 2)
        echo "$n is Prime";
    else
        echo "$n is Not Prime";
}
?>
</body>
</html>
________________________________________________________________________________
FACTORIAL
<!DOCTYPE html>
<html>
<body>
<form method="post">
Enter Number: <input name="num">
<input type="submit" value="Factorial">
</form>

<?php
if($_POST){
    $n = $_POST['num'];
    $fact = 1;
    for($i=1; $i<=$n; $i++){
        $fact = $fact * $i;
    }
    echo "Factorial of $n is $fact";
}
?>
</body>
</html>
________________________________________________________________________________
FIBONACCI SERIES
<!DOCTYPE html>
<html>
<body>
<form method="post">
Enter Limit: <input name="limit">
<input type="submit" value="Generate">
</form>

<?php
if($_POST){
    $n = $_POST['limit'];
    $a = 0;
    $b = 1;
    echo "Fibonacci Series: ";
    echo "$a $b ";
    for($i=2; $i<$n; $i++){
        $c = $a + $b;
        echo "$c ";
        $a = $b;
        $b = $c;
    }
}
?>
</body>
</html>
________________________________________________________________________________
ARMSTRONG NUMBER
<!DOCTYPE html>
<html>
<body>
<form method="post">
Enter Number: <input type="text" name="num">
<input type="submit" value="Check Armstrong">
</form>

<?php
if($_POST){
    $n = $_POST['num'];
    $sum = 0;
    $temp = $n;
    
	while($temp > 0){
        $d = $temp % 10;
        $sum = $sum + $d * $d * $d;
        $temp = (int)($temp / 10);
    }
    
	if($sum == $n)
        echo "$n is Armstrong";
    else
        echo "$n is Not Armstrong";
}
?>
</body>
</html>
________________________________________________________________________________
REVERSE A STRING
<!DOCTYPE html>
<html>
<body>
<form method="post">
Enter String: <input type="text" name="str">
<input type="submit" value="Reverse">
</form>

<?php
if($_POST){
    $s = $_POST['str'];
    echo "Reversed String: " . strrev($s);
}
?>
</body>
</html>
________________________________________________________________________________
<!DOCTYPE html>
<html>

<body>
	<form method="post">
        <input name="num1"> <br>
		<input name="num2"> <br>
        <select name="operator">
            <option value="+">+</option>
            <option value="-">-</option>
            <option value="*">*</option>
            <option value="/">/</option>
        </select>
        <input type="submit" name="calculate" value="=">
    </form>

    <?php
    if (isset($_POST['calculate'])) {
        $num1 = $_POST['num1'];
        $num2 = $_POST['num2'];
        $operator = $_POST['operator'];

        if (is_numeric($num1) && is_numeric($num2)) {
            switch ($operator) {
                case "+":
                    $result = $num1 + $num2;
                    break;
                case "-":
                    $result = $num1 - $num2;
                    break;
                case "*":
                    $result = $num1 * $num2;
                    break;
				case "/":
					if ($num2 == 0) {
						$result = "Cannot divide by zero!";
					} 
					else {
						$result = $num1 / $num2;
					}
					break;

            }
            echo "<p><b>$result</b></p>";
        } 
		else {
            echo "<p>Please enter valid numbers.</p>";
        }
    }
    ?>
</body>
</html>

________________________________________________________________________________
FORM VALIDATION
<!DOCTYPE html>
<html>
<body>

<form method="post">
  Name: <input name="name"><br>
  Email: <input name="email"><br>
  <input type="submit" value="Submit">
</form>

<?php
if($_POST){
  $name = $_POST['name'];
  $email = $_POST['email'];

  if(empty($name) || empty($email)){
    echo "Please fill in all fields.";
  } 
  elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    echo "Invalid email format.";
  } 
  else {
    echo "Form submitted successfully!";
  }
}
?>
</body>
</html>
________________________________________________________________________________
FORM LOGIN
<!DOCTYPE html>
<html>
<body>
<form method="post">
Username: <input type="text" name="user"><br>
Password: <input type="password" name="pass"><br>
<input type="submit" value="Login">
</form>

<?php
if($_POST){
    $u = $_POST['user'];
    $p = $_POST['pass'];

    if($u == "admin" && $p == "1234")
        echo "Login Successful!";
    else
        echo "Invalid Credentials";
}
?>
</body>
</html>
________________________________________________________________________________
