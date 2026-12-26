<?

	$q=array();
	$q[]="DELETE FROM ".PREFIX_TBL."_config WHERE param='version'";

  	foreach($q as $i=>$query)
	{
		$sql->Update($query);
	}


?>