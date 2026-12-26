<?

	$q=array();
	$q[]="DELETE FROM `".PREFIX_TBL."_cron` WHERE module='comptabilite' AND scripts='echeances'";

	$query="SELECT id FROM ".PREFIX_TBL."_cron WHERE module='admin' AND script='echeances'";
	$res=$sql->QueryRow($query);

	if ($res["id"]==0)
	{		
		$q[]="INSERT INTO `".PREFIX_TBL."_cron` SET description='Notification des �ch�ances', module='admin', script='echeances', schedule='10080', actif='non'";
	}
	
  	foreach($q as $i=>$query)
	{
		$sql->Update($query);
	}

?>