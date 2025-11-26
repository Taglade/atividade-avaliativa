<?php

	include 'lib/app.php';

	function capital_pais() {

		$sql = "
		SELECT p.Code,p.Name,c.Name AS Capital
		FROM country AS p,city AS c
		WHERE p.Capital=c.ID
		";

		return executaSelect($sql);
	}


?>

<h1>Capitais dos países </h1>

<table class="table table-striped table-sm table-bordered">
	<thead>
		<tr>
            <th scope="col">Código</th>
            <th scope="col">País</th>
			<th scope="col">Capital</th>
		</tr>
	</thead>
	<tbody>
		<?php foreach(capital_pais() as $c) { ?> 
			<tr>
                <td><?=$c['Code']?></td>
                <td><?=$c['Name']?></td>
                <td><?=$c['Capital']?></td>
			</tr>
		<?php } ?>
	</tbody>
</table>
