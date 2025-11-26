<?php

	include 'lib/app.php';

	function cre() {

		$sql = "
		SELECT c.Code,c.Name,c.LifeExpectancy 
        FROM country AS c 
        WHERE c.LifeExpectancy IS NOT NULL 
        ORDER BY c.LifeExpectancy;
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
			<th scope="col">Expectativa de vida</th>
		</tr>
	</thead>
	<tbody>
		<?php foreach(cre() as $c) { ?> 
			<tr>
                <td><?=$c['Code']?></td>
                <td><?=$c['Name']?></td>
                <td><?=$c['LifeExpectancy']?></td>
			</tr>
		<?php } ?>
	</tbody>
</table>
