<?php
echo "<h2>1) Basic Output & Conditional Logic</h2>";
$name = "Pramisha Aryal";
$date = date("2006-12-4");
$hour = date("H");
if($hour < 12) $time = "Morning";
elseif($hour < 18) $time = "Afternoon";
else $time = "Evening";
echo "Your Name: $name<br>";
echo "Today: $date<br>";
echo "Time of Day: $time<br><hr>";

echo "<h2>2) Temperature Decision</h2>";
$temp = 27;
if($temp < 15) echo "Cold";
elseif($temp <= 30) echo "Warm";
else echo "Hot";
echo "<hr>";

echo "<h2>3) Multiplication Table (Form)</h2>";
?>
<form method="post">
    Enter Number: <input type="number" name="mulNum">
    <button>Generate</button>
</form>
<?php
if(isset($_POST['mulNum'])){
    $n = $_POST['mulNum'];
    for($i=1;$i<=10;$i++){
        echo "$n x $i = ".$n*$i."<br>";
    }
}
echo "<hr>";

echo "<h2>4) Reverse String Manually</h2>";
?>
<form method="post">
    Enter Word: <input type="text" name="revWord">
    <button>Reverse</button>
</form>
<?php
if(isset($_POST['revWord'])){
    $w = $_POST['revWord'];
    $rev = "";
    for($i=strlen($w)-1;$i>=0;$i--){
        $rev .= $w[$i];
    }
    echo "Reversed: $rev";
}
echo "<hr>";

echo "<h2>5) Count Vowels</h2>";
?>
<form method="post">
    Enter Sentence: <input type="text" name="vowelText">
    <button>Count</button>
</form>
<?php
if(isset($_POST['vowelText'])){
    $text = strtolower($_POST['vowelText']);
    $count = 0;
    $vowels = ['a','e','i','o','u'];
    for($i=0;$i<strlen($text);$i++){
        if(in_array($text[$i], $vowels)) $count++;
    }
    echo "Vowels: $count";
}
echo "<hr>";

echo "<h2>6) User Info Preview</h2>";
?>
<form method="post">
    Name: <input type="text" name="pName"><br>
    Age: <input type="number" name="pAge"><br>
    Language: <input type="text" name="pLang"><br>
    <button>Submit</button>
</form>
<?php
if(isset($_POST['pName'])){
    if($_POST['pName'] && $_POST['pAge'] && $_POST['pLang']){
        echo "Preview:<br>";
        echo "Name: ".$_POST['pName']."<br>";
        echo "Age: ".$_POST['pAge']."<br>";
        echo "Language: ".$_POST['pLang']."<br>";
    } else echo "<p class='error'>All fields required.</p>";
}
echo "<hr>";

echo "<h2>7) Required Fields Validation</h2>";
?>
<form method="post">
    Full Name: <input type="text" name="fullName"><br>
    Email: <input type="text" name="fullEmail"><br>
    <button>Check</button>
</form>
<?php
if(isset($_POST['fullName'])){
    if($_POST['fullName']=="" || $_POST['fullEmail']=="")
        echo "<p class='error'>Fields cannot be empty</p>";
    else
        echo "<p class='success'>All good!</p>";
}
echo "<hr>";

echo "<h2>8) Manual Email Check</h2>";
?>
<form method="post">
    Enter Email: <input type="text" name="checkEmail">
    <button>Validate</button>
</form>
<?php
if(isset($_POST['checkEmail'])){
    $e = $_POST['checkEmail'];
    if(strpos($e, "@")===false || strpos($e,".")===false || strpos($e,"@")==0)
        echo "Email format incorrect (basic check).";
    else echo "Email looks OK.";
}
echo "<hr>";

echo "<h2>9) Password Rule Validator</h2>";
?>
<form method="post">
    Password: <input type="password" name="pass"><br>
    <button>Check</button>
</form>
<?php
if(isset($_POST['pass'])){
    $p = $_POST['pass'];
    if(strlen($p)<8) echo "Minimum 8 characters<br>";
    if(!preg_match('/[0-9]/', $p)) echo "Must include a number<br>";
    if(!preg_match('/[\W]/', $p)) echo "Must include special character<br>";
    if(strlen($p)>=8 && preg_match('/[0-9]/',$p) && preg_match('/[\W]/',$p))
        echo "Password Valid";
}
echo "<hr>";

echo "<h2>10) Simple Calculator (Switch)</h2>";
?>
<form method="post">
    Number 1: <input type="number" name="n1"><br>
    Number 2: <input type="number" name="n2"><br>
    Operation: 
    <select name="op">
        <option value="add">Add</option>
        <option value="sub">Subtract</option>
        <option value="mul">Multiply</option>
        <option value="div">Divide</option>
    </select>
    <button>Calculate</button>
</form>
<?php
if(isset($_POST['op'])){
    $a = $_POST['n1'];
    $b = $_POST['n2'];
    switch($_POST['op']){
        case "add": echo $a+$b; break;
        case "sub": echo $a-$b; break;
        case "mul": echo $a*$b; break;
        case "div": echo $b!=0 ? $a/$b : "Cannot divide by zero"; break;
    }
}
echo "<hr>";

echo "<h2>11) Email Finder in Array</h2>";
$users = [
  ["email"=>"ram@gmail.com"],
  ["email"=>"sita@gmail.com"],
  ["email"=>"hari@gmail.com"]
];
$newEmail = "sita@gmail.com";
$exists = false;
foreach($users as $u){
    if($u["email"]==$newEmail){ $exists=true; break; }
}
echo $exists ? "Email already exists" : "Email available";
echo "<hr>";

echo "<h2>12) Read JSON File</h2>";
$json = '[{"name":"Keyboard","price":1500},{"name":"Mouse","price":700}]';
$products = json_decode($json, true);
foreach($products as $p){
    echo $p['name']." - ".$p['price']."<br>";
}
echo "<hr>";

echo "<h2>13) Registration Preview Only</h2>";
?>
<form method="post">
Name: <input type="text" name="rName"><br>
Email: <input type="email" name="rEmail"><br>
Password: <input type="password" name="rPass"><br>
Confirm: <input type="password" name="rCPass"><br>
<button>Preview</button>
</form>
<?php
if(isset($_POST['rName'])){
    if($_POST['rName'] && $_POST['rEmail'] && $_POST['rPass'] && $_POST['rCPass']){
        if($_POST['rPass']==$_POST['rCPass']){
            $str = strlen($_POST['rPass'])>=8 ? "Strong" : "Weak";
            echo "Registration Preview:<br>";
            echo "Name: ".$_POST['rName']."<br>";
            echo "Email: ".$_POST['rEmail']."<br>";
            echo "Password Strength: $str<br>";
        } else echo "<p class='error'>Password mismatch</p>";
    } else echo "<p class='error'>All fields required</p>";
}
echo "<hr>";

echo "<h2>14) Array to JSON</h2>";
$data = ["username"=>"student123","role"=>"learner","active"=>true];
echo json_encode($data);
echo "<hr>";

echo "<h2>15) Random OTP</h2>";
echo rand(100000,999999);
echo "<hr>";

echo "<h2>16) Simple Login</h2>";
?>
<form method="post">
Username: <input type="text" name="lUser"><br>
Password: <input type="password" name="lPass"><br>
<button>Login</button>
</form>
<?php
if(isset($_POST['lUser'])){
    if($_POST['lUser']=="admin" && $_POST['lPass']=="1234@admin")
        echo "Welcome Admin";
    else echo "Invalid credentials";
}
?>

</body>
</html>
