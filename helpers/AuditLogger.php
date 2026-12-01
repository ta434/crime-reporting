<?php
declare(strict_types=1);
require_once __DIR__.'/Database.php';
require_once __DIR__.'/Security.php';

final class AuditLogger
{
    public static function log(string $action, ?string $entityType=null, ?string $entityId=null, array $details=[]): void
    {
        $user=Security::user();
        $db=Database::connection();
        $st=$db->prepare('INSERT INTO audit_logs(user_id,action,entity_type,entity_id,ip_address,user_agent,details) VALUES(?,?,?,?,?,?,?)');
        $st->execute([$user['id']??null,$action,$entityType,$entityId,$_SERVER['REMOTE_ADDR']??null,substr($_SERVER['HTTP_USER_AGENT']??'',0,255),json_encode($details,JSON_UNESCAPED_SLASHES)]);
    }
}
