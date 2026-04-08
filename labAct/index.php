<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payroll System</title>
</head>
<body>
    <div class="container">
    <H1>Payroll</H1>
    <form class ="txn-form" method="post" action="create.php">

<label for="id">ID:</label>
<input type="text" id="id" name="id" Placeholder="Employees ID" required> <br>

<label for="name">Full Name:</label>
<input type="text" id="name" name="name" Placeholder="Complete Name" required> <br>

<label for="position">Position:</label>
<select id="position" name="position" Placeholder="Position" required>
<option value="" disabled selected>Select Position</option> 
<option value="manager">Manager</option>
<option value="cashier">Cashier</option> </select><br>    

<label for="rate">Daily Rate:</label>
<input type="text" id="rate" name="rate" Placeholder="Rate" required> <br>

<label for="worked">Working days</label>
<input type="text" id="worked" name="worked" Placeholder="No. of Working Days" required> <br>

<label for="absents">Days absents</label>
<input type="text" id="absents" name="absents" Placeholder="No. of Days Absent"> <br>

<button type="submit" name="employee">Submit Payroll</button>
</form>
</div>
</body>
</html>
