<?php

	include 'lib/app.php';

	function asia() {

		$sql = "
		SELECT c.Code,c.Name,c.Continent 
        FROM country AS c 
        WHERE c.Continent='Asia';

		";

		return executaSelect($sql);
	}


?>

<h1>Países da Ásia </h1>

<table class="table table-striped table-sm table-bordered">
	<thead>
		<tr>
            <th scope="col">Código</th>
            <th scope="col">País</th>
			<th scope="col">Continente</th>
		</tr>
	</thead>
	<tbody>
		<?php foreach(asia() as $c) { ?> 
			<tr>
                <td><?=$c['Code']?></td>
                <td><?=$c['Name']?></td>
                <td><?=$c['Continent']?></td>
			</tr>
		<?php } ?>
	</tbody>
</table>
