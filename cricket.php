
<?php
$players = array("Virat Kohli", "Rohit Sharma", "KL Rahul",
                 "Hardik Pandya", "Jasprit Bumrah");
?>

<html>
<head>
<style>
body {
    text-align: center;
    background-color: lightgreen;
}
.box {
    background-color: white;
    width: 600px;
    height:700px;
    margin: auto;
    padding: 20px;
    border: 2px solid black;
}
h2 {
    background-color: blue;
    color: white;
    padding: 10px;
}
th {
    background-color: orange;
    color: white;
}
td {
    background-color: lightblue;
}
table {
    width: 100%;
}
</style>
</head>

<body>

<div class="box">
<h2>INDIAN CRICKET PLAYERS</h2>

<table border="1" cellpadding="10">
<tr>
<th>Sl.No</th>
<th>Player Name</th>
</tr>

<?php
$i = 1;
foreach ($players as $p) {
    echo "<tr>";
    echo "<td>$i</td>";
    echo "<td>$p</td>";
    echo "</tr>";
    $i++;
}
?>

</table>
</div>

</body>
</html>

