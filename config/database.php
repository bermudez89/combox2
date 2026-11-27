
<?php

    // Supabase cloud connection
    $supa_host     = "aws-0-us-west-2.pooler.supabase.com";
    $supa_port     = "6543";
    $supa_user     = "postgres.ixyokxbjotqldzwjtaix";
    $supa_dbname   = "postgres";
    $supa_password = "unicesmag@@";

    // PostgreSQL connection
    $supa_conn = pg_connect("
        host=$supa_host
        port=$supa_port
        dbname=$supa_dbname
        user=$supa_user
        password=$supa_password
    ");

    if (!$supa_conn) {
        die("Error supa_connection!!!");
    }else {
        
}
?>

        
