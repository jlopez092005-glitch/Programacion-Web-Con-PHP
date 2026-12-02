<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo.css">
    <title>Document</title>
</head>
<body>
    <p> Lista De Productos </p>
    <?php
        $Productos=["Cuaderno","Libro","Lapiz","Borrador"];
?>
<ul>
    <?php foreach ($Productos as $producto) :?>
    <li> <?php echo $producto; ?>  </li>
    <?php endforeach; ?>
</ul>


</body>
</html>
