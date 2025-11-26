<?php

	include 'lib/app.php';

	function chefe_estado() {

		$sql = "
			SELECT Code, Name, HeadOfState
            FROM country
			WHERE HeadOfState='Elisabeth II'
		";

		return executaSelect($sql);
	}


?>

<h1>Elisabeth II </h1>

<table class="table table-striped table-sm table-bordered">
	<thead>
		<tr>
            <th scope="col">País</th>
            <th scope="col">Nome</th>
            <th scope="col">Chefe de Estado</th>
		</tr>
	</thead>
	<tbody>
		<?php foreach(chefe_estado() as $c) { ?> 
			<tr>
                <td><?=$c['Code']?></td>
                <td><?=$c['Name']?></td>
                <td><?=$c['HeadOfState']?></td>
			</tr>
		<?php } ?>
	</tbody>
</table>
