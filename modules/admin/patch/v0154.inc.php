<?php
  	require (CORE_ROOT."/modules/admin/conf/roles.tmpl.php");

    $q=array();

    $query="SELECT id,role FROM ".PREFIX_TBL."_roles";
    $sql->Query($query);

    for($i=0; $i<$sql->rows; $i++)
    { 
        $sql->GetRow($i);

        if (isset($tabRolesOld[$sql->data["role"]]))
        {
            $q[]="UPDATE ".PREFIX_TBL."_roles SET role='".$tabRolesOld[$sql->data["role"]]."' WHERE id=".$sql->data["id"];
        }

    }


    foreach($q as $i=>$query)
    {
        $sql->Update($query);
    }
