<?php require_once __DIR__ . '/../includes/bootstrap.php'; require_login(); require_once __DIR__ . '/../includes/ai_client.php';
verify_csrf();
$uid=current_user()['id']; $chatId=(int)($_POST['chat_id']??0); $message=trim($_POST['message']??'');
if(!$chatId||$message==='') json_response(['ok'=>false,'error'=>'参数不完整'],400);
$chat=$pdo->prepare('SELECT * FROM ai_chats WHERE id=? AND user_id=?');$chat->execute([$chatId,$uid]); if(!$chat->fetch()) json_response(['ok'=>false,'error'=>'会话不存在'],404);
$pdo->prepare('INSERT INTO ai_messages(chat_id,role,content,created_at) VALUES(?,?,?,NOW())')->execute([$chatId,'user',$message]);
$rows=$pdo->prepare('SELECT role,content FROM ai_messages WHERE chat_id=? ORDER BY id DESC LIMIT 10');$rows->execute([$chatId]);$history=array_reverse($rows->fetchAll());
$messages=[['role'=>'system','content'=>ai_system_prompt()]]; foreach($history as $r){$messages[]=['role'=>$r['role'],'content'=>$r['content']];}
$result=ai_chat($messages); if(!$result['ok']) json_response(['ok'=>false,'error'=>$result['error']],500);
$reply=$result['content'];$pdo->prepare('INSERT INTO ai_messages(chat_id,role,content,created_at) VALUES(?,?,?,NOW())')->execute([$chatId,'assistant',$reply]);$mid=$pdo->lastInsertId();
if($message && mb_strlen($message)<40){$pdo->prepare('UPDATE ai_chats SET title=?, updated_at=NOW() WHERE id=?')->execute([$message,$chatId]);}else{$pdo->prepare('UPDATE ai_chats SET updated_at=NOW() WHERE id=?')->execute([$chatId]);}
json_response(['ok'=>true,'reply'=>$reply,'message_id'=>$mid]);
