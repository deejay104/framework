<?php

	$q="TRUNCATE ".PREFIX_TBL."_token";
	$sql->Update($q);

	$q=array();
	$query="SELECT id FROM ".PREFIX_TBL."_cron WHERE module='admin' AND script='expire'";
	$res=$sql->QueryRow($query);
	if (!isset($res["id"]))
	{		
		$q[]="INSERT INTO `".PREFIX_TBL."_cron` SET description='Expire les éléments', module='admin', script='expire', schedule='1440', actif='non'";
	}
	
  	foreach($q as $i=>$query)
	{
		$sql->Update($query);
	}

?>