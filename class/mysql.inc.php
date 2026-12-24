<?php

class mysql_core{
	public $id=0;
	public $user="";
	public $host="";
	public $db="";
	public $show="";
	public $result="";
	public $query="";
	public $rows="";
	public $data="";
	public $numfields="";
	public $a_rows="";

	# Constructor
	function __construct($user="phpuser",$pass="php",$host="localhost",$db="test",$port=3306){
		$this->user=$user;
		$this->host=$host;
		$this->db=$db;
		$this->show=true;

		//$this->class = new mysqli($this->host,$this->user,$pass,$this->db,$port);

		$this->id=@mysqli_connect($this->host,$this->user,$pass,$db,$port);

		if (mysqli_connect_errno()) {
			$this->mysql_ErrorMsg("Échec de la connexion : ".mysqli_connect_error());
		}		
		mysqli_set_charset($this->id,'utf8');
	}

	# Close the connection
	function closedb(){
		$this->result=@mysqli_close($this->id);
	}


///////////////////////////////////////////	

	# Delete rows from a table
	function Delete($query){
		$this->result=@mysqli_query($this->id,$query) or
			$this->mysql_ErrorMsg("Unable to perform Delete: $query");
		$this->a_rows=@mysqli_affected_rows($this->id);
	}

	# Update elements in database
	function Update($query){
		try {
			$this->result=mysqli_query($this->id,$query) or
				$this->mysql_ErrorMsg("Unable to perform update: $query",$this->show);
		}
		catch(Exception $e) {
			$this->mysql_ErrorMsg("Unable to perform update: $query",$this->show);
		}
		return $this->a_rows=@mysqli_affected_rows($this->id);

	}
	
	# Insert row into a table
	function Insert($query){
		$this->result=@mysqli_query($this->id,$query) or
			$this->mysql_ErrorMsg("Unable to perform insert: $query",$this->show);
		$this->a_rows=@mysqli_affected_rows($this->id);
		return @mysqli_insert_id($this->id);
	}

	# Get last insert id from an auto_incremented field
	function InsertID(){
		$this->result=@mysqli_insert_id($this->id) or
			$this->mysql_ErrorMsg("Cannot retrieve auto_increment value: $this->id");
		return($this->result);
	}

	# Multiple row return query - Use GetRow function to loop through
	function Query($query){
		$this->result=@mysqli_query($this->id,$query) or
			$this->mysql_ErrorMsg("Unable to perform query: $query",$this->show);
		$this->query=$query;
		$this->rows=@mysqli_num_rows($this->result);
	}

	# Get a row of data from a multiple row query
	function GetRow($row)
	{
		@mysqli_data_seek($this->result,$row) or
			$this->mysql_ErrorMsg("Unable to seek data row: $row for this query $this->query");
		$this->data=@mysqli_fetch_array($this->result) or
			$this->mysql_ErrorMsg("Unable to fetch row: $row",$this->show);
	}
	
	# Single row return query
	function QueryRow($query)
	{
		$this->result=@mysqli_query($this->id,$query) or
			$this->mysql_ErrorMsg("Unable to perform query row: $query",$this->show);
		$this->rows=@mysqli_num_rows($this->result);

		if ($this->rows)
		{
			$this->data=@mysqli_fetch_array($this->result) or
				$this->mysql_ErrorMsg("Unable to fetch data from query row: $query",$this->show);
			$this->numfields=mysqli_num_fields($this->result);
			return($this->data);
		} else {
			return(-1);
		}

	}

	# Single element return query
	function QueryItem($query)
	{
		$this->result=@mysqli_query($this->id,$query) or
			$this->mysql_ErrorMsg("Unable to perform query item: $query");
		$this->rows=@mysqli_num_rows($this->result);
		$this->data=@mysqli_fetch_array($this->result) or
			$this->mysql_ErrorMsg("Unable to fetch data from query item: $query");
		return($this->data[0]);
	}

	# Use if checking for empty query result returns 0 if empty,
	# and 1 if there is at least one result
	function Exists($query)
	{
		$this->result=@mysqli_query($this->id,$query);
		if(@mysqli_num_rows($this->result)) return 1;
		else return 0;
	}

	# Add/Update a line in the table
	function Edit($class,$tab,$id,$val,$comment="")
	{ global $MyOpt,$gl_uid;
		$v="";
		$c="";
		$s="";
		foreach($val as $f=>$d)
		{
			$v.=$s.$f."='".$d."'";
			$c.=$s.$f."->".$d;
			$s=",";
		}

		if (isset($val["creds"]))
		{
			$val["creds"]="na";
		}
		$res=array();
		$res["id"]=0;
		if ($id>0)
		{
			$query="SELECT id FROM ".$tab." WHERE id='".$id."'";
			$res=$this->QueryRow($query);
		}

		if ((isset($res["id"])) && ($res["id"]>0))
		{
			$query="UPDATE ".$tab." SET ".$v." WHERE id='".$id."'";
			$this->Update($query);
			$ret=$id;

			$query ="INSERT INTO ".$MyOpt["tbl"]."_historique (`class` ,`table` ,`idtable` ,`type` ,`comment`,`uid_creat` ,`dte_creat`,`uid_maj` ,`dte_maj`) ";
			$query.="VALUES ('".$class."', '".$tab."', '$id', 'MOD', '".stripslashes(json_encode($val))."', '$gl_uid', '".now()."', '$gl_uid', '".now()."')";
			$this->Insert($query);
		}
		else
		{
			$query="INSERT INTO ".$tab." SET ".$v;
			$ret=$this->Insert($query);

			$query ="INSERT INTO ".$MyOpt["tbl"]."_historique (`class` ,`table` ,`idtable` , `type` ,`comment`,`uid_creat` ,`dte_creat`,`uid_maj` ,`dte_maj`)";
			$query.="VALUES ('".$class."', '".$tab."', '$ret', 'ADD', '".stripslashes(json_encode($val))."', '$gl_uid', '".now()."', '$gl_uid', '".now()."')";
			$this->Insert($query);
		}
		return $ret;
	}

///////////////////////////////////////////
// Requêtes préparées
//
// Même usage et mêmes retours que les méthodes sans "Prep", avec un tableau de valeurs en plus :
// chaque "?" de la requête reçoit une valeur, dans l'ordre, SANS apostrophes autour du "?".
//   $res=$sql->QueryRowPrep("SELECT id,nom FROM t WHERE mail=? AND actif=?",array($mail,"oui"));
// Passer les valeurs brutes : ni addslashes(), ni Esc(), sinon elles sont échappées deux fois.
// Un "?" remplace une valeur, jamais un nom de table ou de colonne.

	# Prepare and execute a query, returns the statement or false
	private function ExecPrep($query,$params,$label)
	{ global $MyOpt;
		$err="";
		$stmt=false;
		try {
			$stmt=mysqli_prepare($this->id,$query);
			if ($stmt===false)
			{
				$err=mysqli_error($this->id);
			}
			else
			{
				$ok=true;
				if (count($params)>0)
				{
					// Tout est envoyé en texte, comme les valeurs entre apostrophes des requêtes actuelles
					$params=array_values($params);
					$ok=mysqli_stmt_bind_param($stmt,str_repeat("s",count($params)),...$params);
				}
				if ((!$ok) || (!mysqli_stmt_execute($stmt)))
				{
					$err=mysqli_stmt_error($stmt);
					$stmt=false;
				}
			}
		}
		catch(Throwable $e) {
			$err=$e->getMessage();
			$stmt=false;
		}

		if ($stmt===false)
		{
			if ((isset($MyOpt["debug"])) && ($MyOpt["debug"]=="on"))
			{
				error_log("MySQL error : ".$err);
			}
			$this->mysql_ErrorMsg("Unable to perform $label: $query",$this->show);
		}
		return $stmt;
	}

	# Execute a SELECT and store the result, returns the number of rows
	private function SelectPrep($query,$params,$label)
	{
		$this->query=$query;
		$this->result=false;
		$this->rows=0;
		$stmt=$this->ExecPrep($query,$params,$label);
		if ($stmt!==false)
		{
			$this->result=mysqli_stmt_get_result($stmt);
			$this->rows=($this->result===false) ? 0 : mysqli_num_rows($this->result);
			mysqli_stmt_close($stmt);
		}
		return $this->rows;
	}

	# Prepared queries return native int/float, convert to text like the other methods
	private function RowText($row)
	{
		foreach($row as $k=>$d)
		{
			if ($d!==null) { $row[$k]=(string)$d; }
		}
		return $row;
	}

	# Multiple row return query - Use GetRowPrep function to loop through
	function QueryPrep($query,$params=array())
	{
		$this->SelectPrep($query,$params,"query");
	}

	# Get a row of data from QueryPrep
	function GetRowPrep($row)
	{
		$this->GetRow($row);
		if (is_array($this->data)) { $this->data=$this->RowText($this->data); }
	}

	# Single row return query, returns -1 if empty
	function QueryRowPrep($query,$params=array())
	{
		if ($this->SelectPrep($query,$params,"query row")==0)
		{
			return(-1);
		}
		$this->data=$this->RowText(mysqli_fetch_array($this->result));
		$this->numfields=mysqli_num_fields($this->result);
		return($this->data);
	}

	# Single element return query
	function QueryItemPrep($query,$params=array())
	{
		if ($this->SelectPrep($query,$params,"query item")==0)
		{
			$this->mysql_ErrorMsg("Unable to fetch data from query item: $query");
			return null;
		}
		$this->data=$this->RowText(mysqli_fetch_array($this->result));
		return($this->data[0]);
	}

	# Returns 0 if empty, and 1 if there is at least one result
	function ExistsPrep($query,$params=array())
	{
		return ($this->SelectPrep($query,$params,"query exists")>0) ? 1 : 0;
	}

	# Update elements in database, returns the number of modified rows
	function UpdatePrep($query,$params=array())
	{
		return $this->WritePrep($query,$params,"update");
	}

	# Delete rows from a table, returns the number of deleted rows
	function DeletePrep($query,$params=array())
	{
		return $this->WritePrep($query,$params,"delete");
	}

	# Insert row into a table, returns the new id
	function InsertPrep($query,$params=array())
	{
		$id=0;
		$this->WritePrep($query,$params,"insert",$id);
		return $id;
	}

	private function WritePrep($query,$params,$label,&$id=0)
	{
		$this->a_rows=-1;
		$stmt=$this->ExecPrep($query,$params,$label);
		if ($stmt!==false)
		{
			$this->a_rows=mysqli_stmt_affected_rows($stmt);
			$id=mysqli_stmt_insert_id($stmt);
			mysqli_stmt_close($stmt);
		}
		return $this->a_rows;
	}

	# Add/Update a line in the table. Same as Edit, with raw values (no addslashes before)
	function EditPrep($class,$tab,$id,$val,$comment="")
	{ global $MyOpt,$gl_uid;
		$set=array();
		$params=array();
		foreach($val as $f=>$d)
		{
			// Un nom de colonne ne peut pas être un "?" : on refuse tout ce qui n'en est pas un
			if (!preg_match("/^[A-Za-z0-9_]+$/D",$f))
			{
				$this->mysql_ErrorMsg("Invalid field name for table $tab",$this->show);
				return 0;
			}
			$set[]="`".$f."`=?";
			$params[]=(string)$d;	// null devient "", comme dans Edit
		}

		if (isset($val["creds"]))
		{
			$val["creds"]="na";
		}

		$res=-1;
		if ($id>0)
		{
			$res=$this->QueryRowPrep("SELECT id FROM ".$tab." WHERE id=?",array($id));
		}

		if ((isset($res["id"])) && ($res["id"]>0))
		{
			$params[]=$id;
			$this->UpdatePrep("UPDATE ".$tab." SET ".implode(",",$set)." WHERE id=?",$params);
			$ret=$id;
			$type="MOD";
		}
		else
		{
			$ret=$this->InsertPrep("INSERT INTO ".$tab." SET ".implode(",",$set),$params);
			$type="ADD";
		}

		$query ="INSERT INTO ".$MyOpt["tbl"]."_historique (`class` ,`table` ,`idtable` ,`type` ,`comment`,`uid_creat` ,`dte_creat`,`uid_maj` ,`dte_maj`) ";
		$query.="VALUES (?,?,?,?,?,?,?,?,?)";
		$json=json_encode($val,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_PARTIAL_OUTPUT_ON_ERROR);
		$this->InsertPrep($query,array($class,$tab,$ret,$type,$json,$gl_uid,now(),$gl_uid,now()));

		return $ret;
	}

	# Escape a value for an existing query. Only safe between quotes: "... WHERE nom='".$sql->Esc($nom)."'"
	# Do not use with the Prep functions
	function Esc($v)
	{
		if (is_array($v)) { return ""; }
		return mysqli_real_escape_string($this->id,(string)$v);
	}

	# MySQL error message function
	function mysql_ErrorMsg($msg,$show=true){
		global $MyOpt,$resume;	
		# Display the error message
		$text ="<font color=\"#ff0000\">Error: MySQL</font><BR>\n";
		if ($show)
		{
			echo "$text";
			
			if ($MyOpt["debug"]=="on")
			{
				echo "<font color=\"#ff0000\">".$msg."</font><BR>\n";
				error_log("MySQL error : ".$msg);
			}
			if ($resume==false)
			{
				exit;
			}
		}
		else
		{
			if ($MyOpt["debug"]=="on")
			{
				error_log("MySQL error : ".$msg);
			}
			return "NOK";
		}
	}


} # End of class


?>
