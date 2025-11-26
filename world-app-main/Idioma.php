<?php

	include 'lib/app.php';

	function idioma() {

		$sql = "
		SELECT p.Code,p.Name,l.Language 
        FROM country AS p,countrylanguage as l 
        WHERE l.CountryCode = p.Code AND l.IsOfficial='T';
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
			<th scope="col">Linguagem</th>
		</tr>
	</thead>
	<tbody>
		<?php foreach(idioma() as $c) { ?> 
			<tr>
                <td><?=$c['Code']?></td>
                <td><?=$c['Name']?></td>
                <td><?=$c['Language']?></td>
			</tr>
		<?php } ?>
	</tbody>
</table>
