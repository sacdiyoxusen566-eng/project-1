<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Calculator PHP</title>
<style>
body{font-family:Arial;background:#1e1e2f;color:#eee;display:flex;justify-content:center;align-items:center;height:100vh;}
.calc{background:#2c2c3c;padding:25px;border-radius:12px;width:320px;text-align:center;}
input,select,button{padding:10px;margin:5px;width:80%;border-radius:6px;border:1px solid #444;background:#3a3a4a;color:#eee;}
button{background:#4f46e5;color:#fff;border:none;cursor:pointer;}
button:hover{background:#3730a3;}
</style>
</head>
<body>
<div class="calc">
<h2>Calculator PHP</h2>
<form method="post" action="calculate.php">
<input type="text" name="a" placeholder="Tirada 1" required><br>
<select name="op">
<option value="+">Add (+)</option>
<option value="-">Subtract (−)</option>
<option value="*">Multiply (×)</option>
<option value="/">Divide (÷)</option>
</select><br>
<input type="text" name="b" placeholder="Tirada 2" required><br>
<button type="submit">Xisaabi</button>
</form>
</div>
</body>
</html>