<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
	<style>
	    .card {
					height: 150px;
					width: 350px;
					border: 1px solid black;
					margin: 10px;
					}
	</style>
</head>
<body>
    <div>
        <?php foreach ($filteredByAge as $b): ?>
           <div class="card">
               <p><?= $b["name"] ?></p>
               <ul>
                   <li><?= $b["investment"] ?></li>
                   <li><?= $b["launched"] ?></li>
                   <li><?= $b["web_url"] ?></li>
               </ul>
           </div>
           <?php endforeach; ?>
    </div>
</body>
</html
