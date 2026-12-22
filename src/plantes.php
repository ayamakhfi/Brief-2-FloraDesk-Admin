<?php
 function getplante($pdo){
    $sql= "select Plante.nom as plante ,Categorie.nom as categori
from Plante
inner join Categorie
on Categorie.id=Plante.Categoried
order by Plante.nom asc";

  $stmt=$pdo->prepare($sql);
  $stmt->execute();

  return $stmt->fetchAll();
 }