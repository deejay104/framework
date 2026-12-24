<?php
    $token=checkVar("token","varchar");

    // Check RESET token
    $gl_uid=verifyToken($token,"token_resetpwd",true);

    if ($gl_uid==-1)
    {
        ApiForbiden("","Token rejected");
    }


    // Update user password

    $pwd=checkVar("password","varchar");
    $usr = new user_core($gl_uid,$sql,false);
    $ret=$usr->SavePassword($pwd);

    $ret=array(
        "status"=>200,
        "message"=>"User password changed"
    );
    echo json_encode($ret);

?>