<?

	$q=array();
	$q[]="UPDATE `".PREFIX_TBL."_echeance` SET uid_creat=uid_create,dte_creat=dte_create";
	$q[]="ALTER TABLE `".PREFIX_TBL."_echeance`  DROP `uid_create`,  DROP `dte_create`";

  	foreach($q as $i=>$query)
	{
		$sql->Update($query);
	}


?>