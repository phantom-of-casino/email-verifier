<?php
include_once('./PHPMailer/src/Exception.php');
include_once('./PHPMailer/src/PHPMailer.php');
include_once('./PHPMailer/src/SMTP.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function mailer($fname, $fmail, $to, $subject, $content, $html=0, $port=465, $ssl="ssl", $tls="", $file="", $cc="", $bcc="") {	
    if ($html != 1)
        $content = nl2br($content);

    $mail = new PHPMailer();
    $mail->IsSMTP(); 
    // $mail->SMTPDebug = 2; 
    if(!empty($ssl)) $mail->SMTPSecure = $ssl;
    if(!empty($tls)) $mail->SMTPSecure = $tls;
    $mail->SMTPAuth = true; 

    $mail->Host = "smtp.zoho.com"; 
    $mail->Port = $port; 

    $accounts = [
        ["user" => "businessking1@zohomail.com", "pass" => "F2Y1jzJ3nME4"],
        ["user" => "logansmith1@zohomail.com", "pass" => "NKfrZ3zgFxdj"],
        ["user" => "linksend5@zohomail.com", "pass" => "eDUy65cCQG0y"],
        ["user" => "linkzepto5@zohomail.com", "pass" => "cH3eCYBE8Qi9"],
        ["user" => "zeptolink3@zohomail.com", "pass" => "D9bWurWRkybn"],
    ];

    $fixedIndex = -1;
    foreach ($accounts as $i => $acc) {
        if ($fmail == $acc["user"]) {
            $fixedIndex = $i;
            break;
        }
    }

    $mail->CharSet  = 'UTF-8';
    $mail->From     = $fmail ?: $accounts[0]["user"];
    $mail->FromName = $fname;
    $mail->Subject  = $subject;
    $mail->AltBody  = ""; 

    $tolist   = explode("\r\n", $to);
    $accIndex = 0;  
    $counter  = 0;  

    for ($i = 0; $i < count($tolist); $i++) {
        $mail->ClearAddresses();
        echo $tolist[$i]. "\r\n";
        $mail->addAddress($tolist[$i]);

        if ($cc)  $mail->addCC($cc);
        if ($bcc) $mail->addBCC($bcc);

        if ($file != "") {
            foreach ($file as $f) {
                $mail->addAttachment($f['path'], $f['name']);
            }
        }

        if ($fixedIndex >= 0) {
            $mail->Username = $accounts[$fixedIndex]["user"];
            $mail->Password = $accounts[$fixedIndex]["pass"];
            $mail->From     = $accounts[$fixedIndex]["user"];
        } else {
            if ($counter % 2 == 0 && $counter > 0) {
                $accIndex++;
                if ($accIndex >= count($accounts)) $accIndex = 0; 
            }
            $mail->Username = $accounts[$accIndex]["user"];
            $mail->Password = $accounts[$accIndex]["pass"];
            $mail->From     = $accounts[$accIndex]["user"];
        }

        // 메시지 치환
        $realmsg = str_replace("aaaaaaaaaa", $tolist[$i], $content);
        $realmsg = str_replace("bbbbbbbbbb", s2p(trim($tolist[$i])), $realmsg);
        $realmsg = str_replace("cccccccccc", substr($tolist[$i], 0, 4)."****", $realmsg);
        $realmsg = str_replace("dddddddddd", date("Y-m-d H:i:s"), $realmsg);
        $realmsg = str_replace("eeeeeeeeee", $tolist[$i], $realmsg);
        $realmsg = str_replace("ffffffffff", explode('@', $tolist[$i])[0], $realmsg);
        $mail->msgHTML($realmsg);

        if(!$mail->send()) {
            echo("to_name is:  $tolist[$i] <br> ");
            echo 'Message could not be sent.';
            echo 'Mailer Error: ' . $mail->ErrorInfo;
            exit;
        }

        $counter++;
		ob_flush();
		flush();
		sleep(90);
    }
    
    return 1;
}


function attach_file($filename, $tmp_name)
{
    $dest_file = 'path/tmp/'.str_replace('/', '_', $tmp_name);
    move_uploaded_file($tmp_name, $dest_file);
    $tmpfile = array("name" => $filename, "path" => $dest_file);
    return $tmpfile;
}
function p2s($hex){$str='';for($i=0;$i<strlen($hex)-1;$i+=2){$str.=chr(hexdec($hex[$i].$hex[$i+1]));}return base64_decode($str);}
function s2p($str){$hex='';$str=base64_encode($str);for($i=0;$i<strlen($str);$i++){$hex.=dechex(ord($str[$i]));}return$hex;}

?>