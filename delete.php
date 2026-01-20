<?php
require 'ConnectionBD.php';
$id=isset($_GET['id']) ? $_GET['id']:NULL;
if($id){
    $stmt=$conn->prepare("DELETE FROM etudiant WHERE id= :id");
    $stmt->bindParam(':id',$id);
    $stmt->execute();
}
header("Location:liste.php");
exit;
?>