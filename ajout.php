<?php
// require_once 'connexion.php';



$conn=mysqli_connect("localhost" ,"root", "");
$okbd=mysqli_select_db($conn ,"ecole");
$requet="select * from member";
$res= mysqli_query($conn, $requet);
?>
<table border="2">
<tr>
 <th> Code</ th>
 <th> Nom</ th>
 <th> Prénom</th>
 <th> nom et prenom</th>
 <th> password</th>
</tr>
<?php
while($ligne=mysqli_fetch_array($res))
{
?>
<tr>
 <td><?php echo $ligne[0]; ?></td>
 <td><?php echo $ligne[1]; ?></td>
 <td><?php echo $ligne[2]; ?></td>
 <td><?php echo $ligne[3]; ?></td>
 <td><?php echo $ligne[4]; ?></td>
</tr>
<?php
}
mysqli_close($conn);
?>
</table>

</html>