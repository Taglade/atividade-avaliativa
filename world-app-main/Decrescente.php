<?php

	include 'lib/app.php';

	function decre() {

		$sql = "
		SELECT c.Code,c.Name,c.GNP 
        FROM country AS c 
        ORDER BY c.GNP DESC;
		";

		return executaSelect($sql);
	}


?>

<h1>Capitais dos países </h1>

<table class="table table-striped table-sm table-bordered">
	<thead>
		<tr>
            <th scope="col">Código</th>
            <th scope="col">Nome</th>
			<th scope="col">GNP</th>
		</tr>
	</thead>
	<tbody>
		<?php foreach(decre() as $c) { ?> 
			<tr>
                <td><?=$c['Code']?></td>
                <td><?=$c['Name']?></td>
                <td><?=$c['GNP']?></td>
			</tr>
		<?php } ?>
	</tbody>
</table>
