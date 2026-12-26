<?php
	$q="INSERT INTO ".PREFIX_TBL."_doc_docs (id_paper,id_doc,name) SELECT uid,id,originalname FROM ".PREFIX_TBL."_document WHERE type='paper' AND actif='oui'";
	$sql->Insert($q);

?>

