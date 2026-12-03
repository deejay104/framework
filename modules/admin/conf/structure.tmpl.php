<?php
$tabTmpl=Array
(
	"actualites" => Array
	(
		"id" => Array("Type" => "int(10) unsigned", "Index" => "PRIMARY", ),
		"titre" => Array("Type" => "varchar(150)", "Default" => "Titre" ),
		"message" => Array("Type" => "text", ),
		"dte_mail" => Array("Type" => "datetime", "Default" => "0000-00-00 00:00:00"),
		"mail" => Array("Type" => "enum('oui','non','draft')", "Default" => "non", ),
		"favori" => Array("Type" => "enum('0','1')", "Default" => "0", "Index"=>1),
		"actif" => Array("Type" => "enum('oui','non')", "Default" => "oui", "Index"=>1),
		"uid_creat" => Array("Type" => "int(10) unsigned", "Index" => "1", "Default" => "0" ),
		"dte_creat" => Array("Type" => "datetime", "Default" => "0000-00-00 00:00:00"),
		"uid_maj" => Array("Type" => "int(11)", ),
		"dte_maj" => Array("Type" => "datetime", "Default" => "0000-00-00 00:00:00"),
	),
	"ameliore_com" => Array
	(
		"id" => Array("Type" => "int(10) unsigned", "Index" => "PRIMARY", ),
		"fid" => Array("Type" => "int(10) unsigned", "Index" => "1"),
		"description"=>Array("Type"=>"text"),
		"actif"=>Array("Type"=>"enum('oui','non')", "Default" => "oui", "Index" => "1",),
		"uid_dist" => Array("Type" => "int(10) unsigned", "Default" => "0"),
		"uid_creat" => Array("Type" => "int(10) unsigned", "Default" => "0"),
		"dte_creat" => Array("Type" => "datetime", "Default" => "0000-00-00 00:00:00"),
		"uid_maj" => Array("Type" => "int(10) unsigned", "Default" => "0", ),
		"dte_maj" => Array("Type" => "datetime", "Default" => "0000-00-00 00:00:00", ),
	),
	"config" => Array
	(
		"id" => Array("Type" => "int(10) unsigned", "Index" => "PRIMARY", ),
		"param" => Array("Type" => "varchar(20)", "Index"=>1 ),
		"name1" => Array("Type" => "varchar(30)", "Index"=>1 ),
		"name2" => Array("Type" => "varchar(30)", "Index"=>1 ),
		"value" => Array("Type" => "text" ),
		"dte_creat" => Array("Type" => "datetime", "Default" => "0000-00-00 00:00:00" ),
	),
	"cron" => Array
	(
		"id" => Array("Type" => "int(10) unsigned", "Index" => "PRIMARY", ),
		"description" => Array("Type" => "varchar(40)", ),
		"module" => Array("Type" => "varchar(20)", ),
		"script" => Array("Type" => "varchar(20)", ),
		"schedule" => Array("Type" => "int(10) unsigned", ),
		"lastrun" => Array("Type" => "datetime", "Default" => "0000-00-00 00:00:00"),
		"nextrun" => Array("Type" => "datetime", "Default" => "0000-00-00 00:00:00"),
		"txtretour" => Array("Type" => "varchar(20)", ),
		"txtlog" => Array("Type" => "text", ),
		"actif" => Array("Type" => "enum('oui','non')", "Default" => "oui", ),
	),
	"document" => Array
	(
		"id" => Array("Type" => "int(10) unsigned", "Index" => "PRIMARY", ),
		"name" => Array("Type" => "varchar(100)", ),
		"originalname" => Array("Type" => "varchar(100)", ),
		"filename" => Array("Type" => "varchar(20)", ),
		"uid" => Array("Type" => "int(10) unsigned", "Default" => 0, "Index" => "1", ),
		"type" => Array("Type" => "varchar(10)", "Index" => "1", ),
		"dossier" => Array("Type" => "tinytext", ),
		"droit" => Array("Type" => "varchar(3)", ),
		"storage" => Array("Type" => "varchar(10)", "Default" => "local" ),
		"size" => Array("Type" => "int(11) unsigned"),
		"actif" => Array("Type" => "enum('oui','non')", "Default" => "oui", "Index"=>1),
		"uid_creat" => Array("Type" => "int(10) unsigned", "Default" => "0"),
		"dte_creat" => Array("Type" => "datetime", "Default" => "0000-00-00 00:00:00"),
		"uid_maj" => Array("Type" => "int(10) unsigned","Default" => 0, ),
		"dte_maj" => Array("Type" => "datetime", "Default" => "0000-00-00 00:00:00"),
	),
	"droits" => Array
	(
		"id" => Array("Type" => "int(10) unsigned", "Index" => "PRIMARY", ),
		"groupe" => Array("Type" => "varchar(5)", "Index" => "1", ),
		"uid" => Array("Type" => "int(10) unsigned", "Default" => 0, "Index" => "1", ),
		"uid_creat" => Array("Type" => "int(10) unsigned", "Default" => "0"),
		"dte_creat" => Array("Type" => "datetime", "Default" => "0000-00-00 00:00:00"),
	),
	"export" => Array
	(
		"id" => Array("Type" => "int(10) unsigned", "Index" => "PRIMARY", ),
		"nom" => Array("Type" => "varchar(50)", ),
		"description" => Array("Type" => "text", ),
		"requete" => Array("Type" => "text", ),
		"param" => Array("Type" => "varchar(50)", ),
		"droit_r" => Array("Type" => "char(3)", ),
	),
	"forums" => Array
	(
		"id" => Array("Type" => "int(10) unsigned", "Index" => "PRIMARY", ),
		"fid" => Array("Type" => "int(10) unsigned", "Default" => "0", "Index" => "1", ),
		"fil" => Array("Type" => "int(10) unsigned", "Default" => "0", "Index" => "1", ),
		"titre" => Array("Type" => "varchar(104)", ),
		"message" => Array("Type" => "text", ),
		"pseudo" => Array("Type" => "varchar(104)", ),
		"mail_diff" => Array("Type" => "varchar(104)", ),
		"actif" => Array("Type" => "enum('oui','non')", "Default" => "oui", "Index" => "1", ),
		"droit_r" => Array("Type" => "char(3)", ),
		"droit_w" => Array("Type" => "char(3)", ),
		"mailing" => Array("Type" => "int(11)", "Default" => "0", ),
		"uid_creat" => Array("Type" => "int(10) unsigned", "Default" => "0"),
		"dte_creat" => Array("Type" => "datetime", "Default" => "0000-00-00 00:00:00"),
		"uid_maj" => Array("Type" => "int(10) unsigned", "Default" => "0" ),
		"dte_maj" => Array("Type" => "datetime", "Default" => "0000-00-00 00:00:00", ),
	),
	"forums_lus" => Array
	(
		"id" => Array("Type" => "int(10) unsigned", "Index" => "PRIMARY", ),
		"forum_id" => Array("Type" => "int(10) unsigned"),
		"forum_msg" => Array("Type" => "int(10) unsigned", "Index" => "1", ),
		"forum_usr" => Array("Type" => "int(10) unsigned", "Index" => "1", ),
		"forum_date" => Array("Type" => "datetime", "Default" => "0000-00-00 00:00:00"),
	),
	"historique" => Array
	(
		"id" => Array("Type" => "int(10) unsigned", "Index" => "PRIMARY", ),
		"class" => Array("Type" => "varchar(20)", ),
		"table" => Array("Type" => "varchar(30)", "Index" => "1", ),
		"idtable" => Array("Type" => "bigint(20) unsigned", "Index" => "1", ),
		"type" => Array("Type" => "varchar(3)", ),
		"comment" => Array("Type" => "text", ),
		"uid_creat" => Array("Type" => "int(10) unsigned", "Default" => "0"),
		"dte_creat" => Array("Type" => "datetime", "Default" => "0000-00-00 00:00:00"),
		"uid_maj" => Array("Type" => "int(10) unsigned", "Default" => "0"),
		"dte_maj" => Array("Type" => "datetime", "Default" => "0000-00-00 00:00:00", ),
	),
	"login" => Array
	(
		"id" => Array("Type" => "int(10) unsigned", "Index" => "PRIMARY", ),
		"username" => Array("Type" => "varchar(100)", ),
		"dte_maj" => Array("Type" => "datetime", "Default" => "0000-00-00 00:00:00", ),
		"status" => Array("Type" => "enum('password','token','rejected','na')", "Default" => "na"),
		"srcip" => Array("Type" => "varchar(16)"),
		"header" => Array("Type" => "varchar(200)", ),
		"type" => Array("Type" => "text", ),
	),
	"mailtmpl" => Array
	(
		"id" => Array("Type" => "int(10) unsigned", "Index" => "PRIMARY", ),
		"nom" => Array("Type" => "varchar(12)","Index"=>"1"),
		"titre" => Array("Type" => "varchar(100)"),
		"corps" => Array("Type" => "text"),
		"balise" => Array("Type" => "varchar(100)"),
		"uid_creat" => Array("Type" => "int(10) unsigned", "Default" => "0"),
		"dte_creat" => Array("Type" => "datetime", "Default" => "0000-00-00 00:00:00"),
		"uid_maj" => Array("Type" => "int(10) unsigned", "Default" => "0" ),
		"dte_maj" => Array("Type" => "datetime", "Default" => "0000-00-00 00:00:00", ),
	),
	"roles" => Array
	(
		"id" => Array("Type" => "int(10) unsigned", "Index" => "PRIMARY", ),
		"groupe" => Array("Type" => "varchar(5)", "Index" => "1", ),
		"role" => Array("Type" => "varchar(40)", "Index" => "1", ),
		"autorise" => Array("Type" => "enum('oui','non')", "Default" => "oui", "Index" => "1"),
		"uid_creat" => Array("Type" => "int(10) unsigned", "Default" => "0"),
		"dte_creat" => Array("Type" => "datetime", "Default" => "0000-00-00 00:00:00"),
		"uid_maj" => Array("Type" => "int(10) unsigned" ),
		"dte_maj" => Array("Type" => "datetime", "Default" => "0000-00-00 00:00:00", ),
	),
	"utildonnees" => Array
	(
		"id" => Array("Type" => "int(10) unsigned", "Index" => "PRIMARY", ),
		"did" => Array("Type" => "int(10) unsigned", "Index" => "1", ),
		"uid" => Array("Type" => "int(11)", "Index" => "1", ),
		"valeur" => Array("Type" => "varchar(255)", ),
		"uid_creat" => Array("Type" => "int(10) unsigned", "Default" => "0"),
		"dte_creat" => Array("Type" => "datetime", "Default" => "0000-00-00 00:00:00"),
		"uid_maj" => Array("Type" => "int(10) unsigned", ),
		"dte_maj" => Array("Type" => "datetime", "Default" => "0000-00-00 00:00:00", ),
	),
	"utildonneesdef" => Array
	(
		"id" => Array("Type" => "int(10) unsigned", "Index" => "PRIMARY", ),
		"ordre" => Array("Type" => "tinyint(3) unsigned", ),
		"nom" => Array("Type" => "varchar(20)", ),
		"type" => Array("Type" => "varchar(10)", ),
		"actif" => Array("Type" => "enum('oui','non')", "Default" => "oui", "Index" => "1"),
		"uid_creat" => Array("Type" => "int(10) unsigned", "Default" => "0"),
		"dte_creat" => Array("Type" => "datetime", "Default" => "0000-00-00 00:00:00"),
		"uid_maj" => Array("Type" => "int(10) unsigned", ),
		"dte_maj" => Array("Type" => "datetime", "Default" => "0000-00-00 00:00:00", ),
	),
	"token" => Array
	(
		"id" => Array("Type" => "int(10) unsigned", "Index" => "PRIMARY", ),
		"uid" => Array("Type" => "int(10) unsigned", "Index" => "1", ),
		"token" => Array("Type" => "varchar(64)", "Index" => "1" ),
		"actif" => Array("Type" => "enum('oui','non')", "Default"=>"oui"),
		"dte_expire" => Array("Type" => "datetime", "Default"=>"0000-00-00 00:00:00"),
		"client_ip" => Array("Type" => "varchar(16)"),
		"uid_creat" => Array("Type" => "int(10) unsigned", "Default" => "0"),
		"dte_creat" => Array("Type" => "datetime", "Default"=>"0000-00-00 00:00:00"),
		"uid_maj" => Array("Type" => "int(10) unsigned", ),
		"dte_maj" => Array("Type" => "datetime", "Default" => "0000-00-00 00:00:00", ),
	),
	"token_resetpwd" => Array
	(
		"id" => Array("Type" => "int(10) unsigned", "Index" => "PRIMARY", ),
		"uid" => Array("Type" => "int(10) unsigned", "Index" => "1", ),
		"token" => Array("Type" => "varchar(64)", "Index" => "1" ),
		"actif" => Array("Type" => "enum('oui','non')", "Default"=>"oui"),
		"dte_expire" => Array("Type" => "datetime", "Default"=>"0000-00-00 00:00:00"),
		"client_ip" => Array("Type" => "varchar(16)"),
		"uid_creat" => Array("Type" => "int(10) unsigned", "Default" => "0"),
		"dte_creat" => Array("Type" => "datetime", "Default"=>"0000-00-00 00:00:00"),
		"uid_maj" => Array("Type" => "int(10) unsigned", ),
		"dte_maj" => Array("Type" => "datetime", "Default" => "0000-00-00 00:00:00", ),
	),
	"token_post" => Array
	(
		"id" => Array("Type" => "int(10) unsigned", "Index" => "PRIMARY", ),
		"uid" => Array("Type" => "int(10) unsigned", "Index" => "1", ),
		"token" => Array("Type" => "varchar(64)", "Index" => "1" ),
		"actif" => Array("Type" => "enum('oui','non')", "Default"=>"oui"),
		"dte_expire" => Array("Type" => "datetime", "Default"=>"0000-00-00 00:00:00"),
		"client_ip" => Array("Type" => "varchar(16)"),
		"uid_creat" => Array("Type" => "int(10) unsigned", "Default" => "0"),
		"dte_creat" => Array("Type" => "datetime", "Default"=>"0000-00-00 00:00:00"),
		"uid_maj" => Array("Type" => "int(10) unsigned", ),
		"dte_maj" => Array("Type" => "datetime", "Default" => "0000-00-00 00:00:00", ),
	),

);


	require_once (CORE_ROOT."/class/user.inc.php");
	$obj=new user_core(0,$sql);
	$obj->genSqlTab($tabTmpl);
	$obj=new groupe_core(0,$sql);
	$obj->genSqlTab($tabTmpl);

	require_once (CORE_ROOT."/class/amelioration.inc.php");
	$obj=new amelioration_core(0,$sql);
	$obj->genSqlTab($tabTmpl);

	require_once (CORE_ROOT."/class/document.inc.php");
	$obj=new document_lus_core(0,$sql);
	$obj->genSqlTab($tabTmpl);

	require_once (CORE_ROOT."/class/folder.inc.php");
	$obj=new folder_core(0,$sql);
	$obj->genSqlTab($tabTmpl);
	$obj=new paper_core(0,$sql);
	$obj->genSqlTab($tabTmpl);
	$obj=new paper_docs_core(0,$sql);
	$obj->genSqlTab($tabTmpl);
	$obj=new paper_read_core(0,$sql);
	$obj->genSqlTab($tabTmpl);
	$obj=new paper_link_core(0,$sql);
	$obj->genSqlTab($tabTmpl);
	$obj=new comment_core(0,$sql);
	$obj->genSqlTab($tabTmpl);

	require_once (CORE_ROOT."/class/tags.inc.php");
	$obj=new tags_core(0,$sql);
	$obj->genSqlTab($tabTmpl);
	$obj=new tags_conf_core(0,$sql);
	$obj->genSqlTab($tabTmpl);

	require_once (CORE_ROOT."/class/echeance.inc.php");
	$obj=new echeance_core(0,$sql);
	$obj->genSqlTab($tabTmpl);
	$obj=new echeancetype_core(0,$sql);
	$obj->genSqlTab($tabTmpl);

?>